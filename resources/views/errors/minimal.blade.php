<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name', 'Reuniones') }}</title>
    {{-- Sin Vite ni BD a propósito: esta página debe verse aunque la app esté rota --}}
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: system-ui, -apple-system, 'Segoe UI', sans-serif; background: #f1f5f9; color: #1e293b; }
        .box { text-align: center; padding: 2rem; max-width: 28rem; }
        .code { font-size: 5rem; font-weight: 800; letter-spacing: -.05em; line-height: 1; background: linear-gradient(120deg, #1d4ed8, #0f172a); -webkit-background-clip: text; background-clip: text; color: transparent; }
        p { color: #64748b; font-size: 1.05rem; margin: 1rem 0 2rem; }
        a { display: inline-block; background: #1d4ed8; color: #fff; text-decoration: none; padding: .7rem 1.4rem; border-radius: .6rem; font-weight: 600; }
        a:hover { background: #1e40af; }
    </style>
</head>
<body>
    <div class="box">
        <div class="code">@yield('code')</div>
        <p>@yield('message')</p>
        <a href="{{ url('/home') }}">Volver al inicio</a>
    </div>
</body>
</html>
