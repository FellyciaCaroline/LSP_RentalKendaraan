<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'RentRide')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f4f6f9;
        }

        .navbar {
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 24px;
        }

        .nav-link {
            font-weight: 500;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        footer {
            margin-top: 60px;
            padding: 25px;
            background: #fff;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
        }
    </style>

</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #212529;">

        <div class="container">

            <a class="navbar-brand" href="{{ route('renter.home') }}">
                <i class="bi bi-car-front-fill"></i>
                RentRide
            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <div class="ms-auto d-flex align-items-center">

                    <div class="dropdown">

                        <button
                            class="btn btn-light dropdown-toggle"
                            data-bs-toggle="dropdown">

                            <i class="bi bi-person-circle"></i>

                            {{ auth()->user()->username }}

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>

                                <h6 class="dropdown-header">

                                    {{ auth()->user()->email }}

                                </h6>

                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>

                                <form action="{{ route('logout') }}" method="GET">

                                    @csrf

                                    <button class="dropdown-item text-danger">

                                        <i class="bi bi-box-arrow-right"></i>

                                        Logout

                                    </button>

                                </form>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </nav>

    <main class="flex-grow-1">

        <div class="container py-4">

            @yield('content')

        </div>

    </main>

    <footer class="bg-dark text-white text-center py-3">

        © {{ date('Y') }} RentRide

    </footer>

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