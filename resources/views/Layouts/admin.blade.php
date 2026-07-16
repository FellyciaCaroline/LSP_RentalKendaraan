<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
        body {
            background: #f4f6f9;
            overflow-x: hidden;
        }

        /* Sidebar */

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #212529;
            position: fixed;
            top: 0;
            left: 0;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            color: white;
            font-size: 22px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: .3s;
        }

        .sidebar a:hover {
            background: #343a40;
            color: white;
        }

        .sidebar .menu-title {
            color: #6c757d;
            font-size: 12px;
            padding: 15px 20px 5px;
            text-transform: uppercase;
        }

        /* Content */

        .main-content {
            margin-left: 250px;
        }

        /* Navbar */

        .top-navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <div class="sidebar-header">
            RentRide Admin
        </div>

        <a href="{{ route('admin.home') }}">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard
        </a>

        <div class="menu-title">
            Verifikasi
        </div>

        <a href="{{ route('admin.renter.index') }}">
            <i class="bi bi-person-check me-2"></i>
            Akun
        </a>

        <a href="{{ route('admin.rental.index') }}">
            <i class="bi bi-car-front me-2"></i>
            Pemesanan
        </a>

        <a href="{{ route('admin.payment.index') }}">
            <i class="bi bi-credit-card me-2"></i>
            Pembayaran
        </a>

        <div class="menu-title">
            Master Data
        </div>

        <a href="{{ route('admin.city.index') }}">
            <i class="bi bi-geo-alt me-2"></i>
            Kota
        </a>

        <a href="{{ route('admin.vehicle.index') }}">
            <i class="bi bi-truck me-2"></i>
            Kendaraan
        </a>

        <a href="{{ route('admin.bankaccount.index') }}">
            <i class="bi bi-bank me-2"></i>
            Bank Account
        </a>

        <div class="menu-title">
            Lainnya
        </div>

        <a href="{{ route('admin.announcement.index') }}">
            <i class="bi bi-megaphone me-2"></i>
            Pengumuman
        </a>

    </div>


    <div class="main-content">

        <!-- Navbar -->

        <nav class="navbar navbar-expand-lg top-navbar">

            <div class="container-fluid">

                <h5 class="mb-0">
                    @yield('title')
                </h5>

                <div class="ms-auto d-flex align-items-center">

                    <span class="me-3">
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->username }}
                    </span>

                    <form action="{{ route('logout') }}" method="GET">
                        @csrf

                        <button class="btn btn-outline-danger btn-sm">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </nav>


        <div class="container-fluid py-4">

            @yield('content')

        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session("success") }}',
            timer: 1800,
            showConfirmButton: false
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '{{ session("error") }}'
        });
    </script>
    @endif
    @stack('scripts')
</body>

</html>