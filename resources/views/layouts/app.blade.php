<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name', 'Reuniones') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @stack('styles')
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ auth()->check() ? route('home') : url('/') }}">
                    <span class="brand-mark"><i class="bi bi-geo-alt-fill"></i></span>
                    {{ config('app.name', 'Reuniones') }}
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i> Inicio</a>
                        </li>
                        @role('admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard', 'meetings.*', 'admin.meetings.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i> Panel</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reporte.*') ? 'active' : '' }}" href="{{ route('admin.reporte.horas') }}"><i class="bi bi-bar-chart-line me-1"></i> Reporte de horas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('ugels.*') ? 'active' : '' }}" href="{{ route('ugels.index') }}"><i class="bi bi-building me-1"></i> UGELs</a>
                            </li>
                        @endrole
                    @endauth
                    </ul>

                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a></li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item ms-lg-2"><a class="btn btn-warning btn-sm px-3" href="{{ route('register') }}">Crear cuenta</a></li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="userMenu" class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ auth()->user()->avatar_url }}" class="avatar avatar-sm border border-2 border-white border-opacity-25" alt="">
                                    <span class="lh-sm text-start">
                                        <span class="d-block text-white">{{ Str::words(auth()->user()->name, 2, '') }}</span>
                                        <small class="d-block fw-normal opacity-75">{{ auth()->user()->cargo ?? 'Sin cargo' }}</small>
                                    </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userMenu">
                                    <a class="dropdown-item" href="{{ route('perfil') }}"><i class="bi bi-person-circle me-2"></i>Mi perfil</a>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4 py-lg-5">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true });
        @if(session('success'))
            Toast.fire({ icon: 'success', title: @json(session('success')) });
        @endif
        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'No se pudo completar', text: @json(session('error')), confirmButtonColor: '#1d4ed8' });
        @endif
    </script>
    @stack('scripts')
</body>
</html>
