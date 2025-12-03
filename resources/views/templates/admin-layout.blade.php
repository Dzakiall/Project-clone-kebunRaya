<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">
    <title>Admin - Kebun Raya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            background: #eef2f3;
            overflow-x: hidden;
        }

        /* Navbar */
        .admin-navbar {
            background: linear-gradient(135deg, #004431, #007a57);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            padding: 12px 25px;
        }

        /* Sidebar */
        .admin-sidebar {
            transition: 0.3s;

            position: fixed;
            top: 76px;
            left: 0;
            width: 240px;
            height: calc(100vh - 76px);
            background: #ffffff;
            border-right: 1px solid #e5e5e5;
            overflow-y: auto;
            box-shadow: 2px 0 6px rgba(0,0,0,0.05);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 22px;
            font-size: 15px;
            font-weight: 500;
            color: #333;
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: #004431;
            color: #fff;
            border-left: 4px solid #00c98d;
        }

        /* Main Content */
        .main-content {
            transition: 0.3s;

            margin-left: 240px;
            margin-top: 76px;
            padding: 25px;
            min-height: calc(100vh - 76px);
            background: #f8f9fc;
        }
            /* Collapsed Sidebar */
        .admin-sidebar.collapsed {
            width: 70px;
        }

        .admin-sidebar.collapsed .sidebar-menu li a span.text {
            display: none;
        }

        .admin-sidebar.collapsed .sidebar-menu li a {
            justify-content: center;
        }

        .main-content.collapsed {
            margin-left: 70px !important;
        }

        /* Auto Highlight Active */
        .sidebar-menu a.active-route {
            background: #004431;
            color: #fff !important;
            border-left: 4px solid #00c98d;
        }
            /* Collapsed Sidebar */
        .admin-sidebar.collapsed {
            width: 70px;
        }

        .admin-sidebar.collapsed .sidebar-menu li a span.text {
            display: none;
        }

        .admin-sidebar.collapsed .sidebar-menu li a {
            justify-content: center;
        }

        .main-content.collapsed {
            margin-left: 70px !important;
        }

        /* Auto Highlight Active */
        .sidebar-menu a.active-route {
            background: #004431;
            color: #fff !important;
            border-left: 4px solid #00c98d;
        }
    </style>
    <script>
        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.querySelector('.admin-sidebar');
            const content = document.querySelector('.main-content');

            sidebar.classList.toggle('collapsed');
            content.classList.toggle('collapsed');
        }
    </script>
</head>

<body>
    <!-- Navbar Admin -->
    <nav class="navbar navbar-expand-lg admin-navbar fixed-top d-flex justify-content-between">
        <button onclick="toggleSidebar()" class="btn btn-light me-3 d-lg-none">
            <i class="fas fa-bars"></i>
        </button>
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="#">
                <img src="{{ asset('images/LOGO.png') }}" alt="Logo" height="42" class="me-2">
                KEBUN RAYA - ADMIN
            </a>

            <div class="d-flex align-items-center">
                <span class="text-white me-3 fw-semibold">
                    <i class="fas fa-user-circle me-1"></i>
                    {{ Auth::user()->name ?? 'Admin' }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm px-3">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </button>
                </form>


            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="admin-sidebar">
        <ul class="sidebar-menu mt-3">
            <li><a href="{{ route('admin.dashboard') }}" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.tickets.index') }}"><i class="fas fa-ticket-alt"></i> Manajemen Tiket</a></li>
            <li><a href="{{ route('admin.plants.index') }}"><i class="fas fa-seedling"></i> Daftar Tanaman</a></li>
            <li><a href="{{ route('admin.galleries.index')}}"><i class="fas fa-images"></i>Daftar Galerie</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
    <script>
        // Auto Highlight Based on URL
        document.addEventListener('DOMContentLoaded', function () {
            const links = document.querySelectorAll('.sidebar-menu a');
            const currentUrl = window.location.href;

            links.forEach(link => {
                if (currentUrl.includes(link.getAttribute('href'))) {
                    link.classList.add('active-route');
                }
            });
        });
    </script>
    <script>
        // Auto Highlight Based on URL
        document.addEventListener('DOMContentLoaded', function () {
            const links = document.querySelectorAll('.sidebar-menu a');
            const currentUrl = window.location.href;

            links.forEach(link => {
                if (currentUrl.includes(link.getAttribute('href'))) {
                    link.classList.add('active-route');
                }
            });
        });
    </script>
</body>
</html>
