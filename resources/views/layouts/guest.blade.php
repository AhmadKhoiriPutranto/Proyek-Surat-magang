<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Surma — Sistem Surat & Administrasi Magang')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body_class', 'neo-body min-h-screen')">
    @yield('content')
    @stack('scripts')
</body>
</html>
