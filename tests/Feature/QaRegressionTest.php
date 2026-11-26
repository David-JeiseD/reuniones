<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Meeting;
use App\Models\Ugel;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class QaRegressionTest extends TestCase
{
    use RefreshDatabase;

    private const LAT = -12.0464;
    private const LNG = -77.0428;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    private function usuario(array $attrs = []): User
    {
        $u = User::factory()->create($attrs + ['perfil_completo' => true]);
        $u->assignRole('usuario');
        return $u;
    }

    private function admin(): User
    {
        $u = User::factory()->create(['perfil_completo' => true]);
        $u->assignRole('admin');
        return $u;
    }

    private function reunion(array $attrs = []): Meeting
    {
        return Meeting::create($attrs + [
            'titulo' => 'Reunión / Test', 'lugar' => 'Sede', 'latitud' => self::LAT, 'longitud' => self::LNG,
            'fecha' => now()->toDateString(), 'hora_inicio' => '08:00',
            'entrada_desde' => '07:00', 'entrada_hasta' => '10:00',
            'salida_desde' => '12:00', 'salida_hasta' => '13:00',
            'entrada_2_desde' => '14:00', 'entrada_2_hasta' => '15:00',
            'salida_2_desde' => '17:00', 'salida_2_hasta' => '18:00',
        ]);
    }

    public function test_invitado_no_puede_marcar_ni_ver_perfil(): void
    {
        $this->postJson('/asistencia/entrada', [])->assertUnauthorized();
        $this->postJson('/asistencia/salida', [])->assertUnauthorized();
        $this->get('/perfil')->assertRedirect('/login');
        $this->get('/completar-perfil')->assertRedirect('/login');
    }

    public function test_rutas_admin_inexistentes_no_dan_500(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/historial-general')->assertNotFound();
        $this->actingAs($admin)->get('/admin/meetings')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/admin/meetings/1/edit')->assertNotFound();
        $this->actingAs($this->usuario())->get('/admin/dashboard')->assertForbidden();
    }

    public function test_crear_reunion_guarda_habilitar_tarde_y_valida_horas(): void
    {
        $data = [
            'titulo' => 'R', 'lugar' => 'L', 'latitud' => self::LAT, 'longitud' => self::LNG,
            'fecha' => now()->toDateString(), 'hora_inicio' => '08:00', 'habilitar_tarde' => '1',
        ];
        $this->actingAs($this->admin())->post('/admin/meetings', $data)
            ->assertSessionHasErrors(['entrada_2_desde', 'entrada_2_hasta']); // tarde sin ventana

        $data += ['entrada_2_desde' => '14:00', 'entrada_2_hasta' => '15:00'];
        $this->post('/admin/meetings', $data)->assertRedirect(route('admin.dashboard'));
        $this->assertTrue((bool) Meeting::first()->habilitar_tarde);

        $this->post('/admin/meetings', $data + ['entrada_desde' => '10:00', 'entrada_hasta' => '09:00'])
            ->assertSessionHasErrors('entrada_hasta');
        $this->post('/admin/meetings', ['latitud' => 'abc'] + $data)->assertSessionHasErrors('latitud');
    }

    public function test_coordenadas_no_numericas_dan_422(): void
    {
        $r = $this->reunion();
        $this->actingAs($this->usuario())
            ->postJson('/asistencia/entrada', ['meeting_id' => $r->id, 'latitud' => 'x', 'longitud' => 'y'])
            ->assertStatus(422);
        $this->postJson('/asistencia/salida', ['meeting_id' => $r->id])->assertStatus(422);
    }

    public function test_entrada_tarde_puntual_no_es_tardanza(): void
    {
        Carbon::setTestNow(now()->setTime(14, 5));
        $r = $this->reunion(['habilitar_tarde' => true]);
        $this->actingAs($this->usuario())
            ->postJson('/asistencia/entrada', ['meeting_id' => $r->id, 'latitud' => self::LAT, 'longitud' => self::LNG])
            ->assertOk()->assertJson(['success' => true]);

        $a = Attendance::first();
        $this->assertSame('Tarde', $a->bloque);
        $this->assertSame('Presente', $a->estado);
        Carbon::setTestNow();
    }

    public function test_tarde_deshabilitada_rechaza_entrada_de_tarde(): void
    {
        Carbon::setTestNow(now()->setTime(14, 5));
        $r = $this->reunion(['habilitar_tarde' => false]);
        $this->actingAs($this->usuario())
            ->postJson('/asistencia/entrada', ['meeting_id' => $r->id, 'latitud' => self::LAT, 'longitud' => self::LNG])
            ->assertForbidden();
        Carbon::setTestNow();
    }

    public function test_usuario_con_perfil_incompleto_puede_cerrar_sesion(): void
    {
        $u = $this->usuario(['perfil_completo' => false]);
        $this->actingAs($u)->get('/home')->assertRedirect(route('perfil.completar'));
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_actualizar_perfil_valida_ugel_y_cargo(): void
    {
        $this->actingAs($this->usuario())
            ->post('/perfil/actualizar', ['name' => 'X', 'ugel_id' => 999, 'cargo' => 'Rey'])
            ->assertSessionHasErrors(['ugel_id', 'cargo']);

        $ugel = Ugel::create(['nombre' => 'UGEL 01']);
        $this->post('/perfil/actualizar', ['name' => 'X', 'ugel_id' => $ugel->id, 'cargo' => 'Docente'])
            ->assertSessionHasNoErrors();
    }

    public function test_consulta_dni_rechaza_formato_invalido(): void
    {
        $this->getJson('/consulta-dni/abc')->assertStatus(422);
    }

    public function test_reunion_con_fecha_datetime_aparece_hoy_y_permite_marcar(): void
    {
        // fecha guardada con hora (p.ej. SQLite o un Carbon): antes rompía /home y calcularEstado
        $r = $this->reunion(['fecha' => today()->toDateTimeString(), 'hora_inicio' => now()->subHour()->format('H:i'),
            'entrada_desde' => now()->subHours(2)->format('H:i'), 'entrada_hasta' => now()->addHour()->format('H:i')]);
        $u = $this->usuario();

        $this->actingAs($u)->get('/home')->assertOk()->assertViewHas('reunionesHoy', fn ($c) => $c->contains($r));
        $this->postJson('/asistencia/entrada', ['meeting_id' => $r->id, 'latitud' => self::LAT, 'longitud' => self::LNG])
            ->assertOk()->assertJson(['success' => true]);
        $this->assertSame('Tardanza', Attendance::first()->estado);
    }

    public function test_admin_conserva_cargo_y_usuario_no_puede_tomarlo(): void
    {
        $ugel = Ugel::create(['nombre' => 'UGEL 01']);
        $datos = ['name' => 'X', 'ugel_id' => $ugel->id, 'cargo' => 'Administrador'];

        $this->actingAs($this->admin())->post('/perfil/actualizar', $datos)->assertSessionHasNoErrors();
        $this->actingAs($this->usuario())->post('/perfil/actualizar', $datos)->assertSessionHasErrors('cargo');
    }

    public function test_reporte_horas_no_marca_como_administrador_a_quien_no_tiene_cargo(): void
    {
        $this->usuario(['name' => 'Sin Cargo Test', 'cargo' => null]);
        $this->actingAs($this->admin())->get('/admin/reporte-horas')
            ->assertOk()
            ->assertViewHas('dataReporte', fn ($d) => $d->firstWhere('nombre', 'Sin Cargo Test')['cargo'] === 'Sin cargo');
    }

    public function test_vistas_principales_renderizan(): void
    {
        $this->reunion(['habilitar_tarde' => true]);
        $this->actingAs($this->usuario())->get('/home')->assertOk()->assertSee('Reuniones de hoy');

        $admin = $this->admin();
        foreach (['/admin/dashboard', '/admin/meetings/create', '/admin/reporte-horas', '/admin/ugels', '/admin/meetings/1/asistencias', '/perfil'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
