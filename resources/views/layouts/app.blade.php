<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BukuKu — Toko Buku Digital & Inspirasi Bacaan Pilihan')</title>
    @php
        $styleVersion = @filemtime(public_path('assets/css/style.css')) ?: '1';
        $scriptVersion = @filemtime(public_path('assets/js/script.js')) ?: '1';
    @endphp
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}?v={{ $styleVersion }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 @yield('body-class')">
    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/script.js') }}?v={{ $scriptVersion }}"></script>
    @stack('scripts')
</body>
</html>
