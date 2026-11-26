<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DniController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MeetingController;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Público (se usa en el registro): limitado para no agotar el token de la API
Route::get('/consulta-dni/{dni}', [DniController::class, 'obtenerDatos'])->middleware('throttle:10,1');

Route::middleware('auth')->group(function () {
    Route::get('/completar-perfil', [UserController::class, 'showCompletarPerfil'])->name('perfil.completar');
    Route::post('/completar-perfil', [UserController::class, 'storeCompletarPerfil'])->name('perfil.guardar');

    Route::post('/asistencia/entrada', [AttendanceController::class, 'marcarEntrada'])->name('asistencia.entrada')->middleware('throttle:10,1');
    Route::post('/asistencia/salida', [AttendanceController::class, 'marcarSalida'])->name('asistencia.salida')->middleware('throttle:10,1');
    Route::get('/perfil', [UserController::class, 'perfil'])->name('perfil');
    Route::post('/perfil/actualizar', [UserController::class, 'actualizarPerfil'])->name('perfil.actualizar');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Dashboard de Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // CRUD de Reuniones
    Route::resource('meetings', MeetingController::class)->only(['index', 'create', 'store']);
    
    // Reporte de Asistencia de una reunión específica
    Route::get('/meetings/{meeting}/asistencias', [AdminController::class, 'verAsistencias'])->name('admin.meetings.asistencias');

    Route::resource('ugels', App\Http\Controllers\Admin\UgelController::class)->only(['index', 'store', 'destroy']);

    Route::get('/meetings/{meeting}/pdf', [AdminController::class, 'generarPDF'])->name('admin.meetings.pdf');

    Route::get('/reporte-horas', [AdminController::class, 'reporteHoras'])->name('admin.reporte.horas');
    Route::get('/reporte-horas/pdf', [AdminController::class, 'descargarReporteHorasPDF'])->name('admin.reporte.horas.pdf');
});