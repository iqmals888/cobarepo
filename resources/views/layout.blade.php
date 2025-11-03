<!DOCTYPE html>
<html>
<head>
    <title>RuangNovel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* === Styling Navbar === */
        .navbar-custom {
            background-color: #2ecc71; /* Hijau cerah */
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 1000; /* pastikan di atas konten */
        }

        .navbar-brand {
            font-weight: bold;
            color: #fff !important;
            letter-spacing: 1px;
        }

        .nav-item .btn-nav {
            background-color: #27ae60;
            color: #fff;
            border-radius: 20px;
            padding: 6px 16px;
            transition: 0.3s ease;
            border: none;
        }

        .nav-item .btn-nav:hover {
            background-color: #1e8449;
            transform: translateY(-2px);
        }

        /* Active Page Highlight */
        .nav-item.active .btn-nav {
            background-color: #1abc9c;
            color: #fff;
        }

        /* Toggler icon warna putih */
        .navbar-toggler {
            border-color: rgba(255,255,255,0.5);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%28255,255,255,1%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
        }

        body {
            background-color: #f9f9f9;
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body>
    <!-- Hapus "navbar-light", ganti jadi "navbar-dark" agar sesuai dengan background hijau -->
    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">📚 RuangNovel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto d-flex align-items-center gap-2">
                    <li class="nav-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
                        <a href="{{ route('beranda') }}" class="btn btn-nav">Beranda</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('tambah') ? 'active' : '' }}">
                        <a href="{{ route('tambah') }}" class="btn btn-nav">Review Kamu</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('tentang') ? 'active' : '' }}">
                        <a href="{{ route('tentang') }}" class="btn btn-nav">Tentang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
