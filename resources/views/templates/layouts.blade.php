<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">

    <title>Kebun Raya</title>

    {{-- 1️⃣ Bootstrap CSS --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">

    {{-- 2️⃣ MDBootstrap CSS --}}
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css"
        rel="stylesheet" />

    {{-- 3️⃣ Font Awesome --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    {{-- 4️⃣ Custom CSS --}}
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: #fff;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        nav.navbar {
            position: absolute;
            top: 0;
            width: 100%;
            background: transparent;
            z-index: 10;
            transition: background-color 0.3s ease;
            padding: 15px 0;
        }

        /* Untuk halaman non-home, navbar perlu background */
        body.non-home-page nav.navbar {
            background: rgba(0, 62, 47, 0.95) !important;
            position: relative !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 50px;
            width: auto;
        }

        .btn-ticket {
            background-color: #003e2f;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            padding: 10px 20px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-ticket:hover {
            background-color: #00694c;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .nav-link {
            color: white !important;
            padding: 8px 15px !important;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #a3d9b1 !important;
        }

        .dropdown-menu {
            background-color: rgba(0, 62, 47, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dropdown-item {
            color: white;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background-color: #00694c;
            color: white;
        }

        .dropdown-divider {
            border-color: rgba(255, 255, 255, 0.2);
        }

        main {
            flex: 1;
            width: 100%;
        }

        footer {
            margin-top: auto;
            background-color: #003e2f !important;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .navbar-collapse {
                background: rgba(0, 62, 47, 0.95);
                padding: 20px;
                border-radius: 10px;
                margin-top: 10px;
            }

            .nav-item {
                margin: 5px 0 !important;
            }

            .d-flex.align-items-center {
                margin-top: 20px;
                justify-content: center;
                width: 100%;
            }
        }
    </style>
</head>

<body class="@if(Request::path() != '/') non-home-page @endif">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/LOGO.png') }}" alt="Logo">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav fw-semibold mx-auto">
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="#">KABAR KEBUN</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="#">KONSERVASI</a>
                    </li>
                    <li class="nav-item mx-2 dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            LOKASI
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Bogor</a></li>
                            <li><a class="dropdown-item" href="#">Cibodas</a></li>
                            <li><a class="dropdown-item" href="#">Bali</a></li>
                        </ul>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="#">TENTANG KAMI</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center ms-lg-3">
                    <!-- BUTTON BELI TIKET -->
                    <a href="{{ route('tickets.index') }}" class="btn btn-ticket me-3">
                        <i class="fas fa-ticket-alt"></i> BELI TIKET
                    </a>

                    @if (Auth::check())
                        <!-- Jika user adalah admin, tampilkan link ke admin -->
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning me-2">
                                <i class="fas fa-cog"></i> Admin
                            </a>
                        @else
                            <!-- Jika user biasa, tampilkan link riwayat -->
                            <a href="{{ route('transactions.history') }}" class="btn btn-outline-light me-2">
                                <i class="fas fa-history"></i> Riwayat
                            </a>
                        @endif

                        <!-- Dropdown User -->
                        <div class="dropdown">
                            <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-user-circle"></i> Profil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('transactions.history') }}">
                                        <i class="fas fa-history"></i> Riwayat Transaksi
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="{{ route('signup') }}" class="btn btn-ticket">
                            <i class="fas fa-user-plus"></i> Daftar
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- Konten utama --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    {{-- <div class="container text-center" style="width: 100%;">
    <footer class="text-white py-4">
            <p>&copy; {{ date('Y') }} Kebun Raya Indonesia. All rights reserved.</p>
        </footer>
    </div> --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const navbar = document.querySelector('nav.navbar');
            const isHomePage = !document.body.classList.contains('non-home-page');

            if (isHomePage) {

                window.addEventListener('scroll', function() {
                    if (window.scrollY > 50) {
                        navbar.style.background = 'rgba(0, 62, 47, 0.95)';
                    } else {
                        navbar.style.background = 'transparent';
                    }
                });

                // Inisialisasi warna navbar
                if (window.scrollY > 50) {
                    navbar.style.background = 'rgba(0, 62, 47, 0.95)';
                }
            }
        });
    </script>
</body>
</html>
