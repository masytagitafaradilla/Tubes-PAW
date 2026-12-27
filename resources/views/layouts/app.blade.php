<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judulHalaman ?? 'Bookspase' }}</title>
    @vite('resources/sass/app.scss')
</head>
<body class="bg-light">
    @include('layouts.nav')

    <main class="container my-4">
        @yield('content')
    </main>

    @vite('resources/js/app.js')
    @sweetAlert
    @stack('scripts')
</body>
</html>
