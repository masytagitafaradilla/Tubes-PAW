<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Book Crossing Kampus')</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    @include('layouts.nav')

    <main class="flex-grow-1 py-4">
        <div class="container">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    <footer class="border-top bg-white py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
            <span>Book Crossing Kampus &mdash; Ruang berbagi &amp; pinjam buku mahasiswa</span>
            <span>&copy; {{ date('Y') }}</span>
        </div>
    </footer>

    @includeIf('sweetalert::alert')
    @stack('scripts')
</body>
</html>
