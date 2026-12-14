<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BukuKu')</title>
    @php
        $styleVersion = @filemtime(public_path('assets/css/style.css')) ?: '1';
    @endphp
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}?v={{ $styleVersion }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 guest-shell">
    <header class="py-3 px-4 border-bottom bg-white shadow-xs guest-header">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-dark" href="{{ route('catalog') }}">
                <span class="brand-icon-box">
                    <i class="bi bi-book-half"></i>
                </span>
                <span class="fw-bold text-slate-900">BukuKu</span>
            </a>
            <a href="{{ route('catalog') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Ke Katalog
            </a>
        </div>
    </header>

    <main class="container my-auto py-5">
        @if (session('success') || session('danger') || session('warning') || session('info'))
            <div class="row justify-content-center mb-3">
                <div class="col-md-7 col-lg-5">
                    @foreach (['success', 'danger', 'warning', 'info'] as $type)
                        @if (session($type))
                            <div class="alert alert-{{ $type }} alert-dismissible fade show border-0 shadow-sm rounded-3 small" role="alert">
                                {{ session($type) }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="py-3 text-center small text-muted">
        &copy; {{ date('Y') }} BukuKu &mdash; Digital Bookstore
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
