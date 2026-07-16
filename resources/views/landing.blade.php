<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentRide - Rental Kendaraan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: #212529;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(33, 37, 41, .85), rgba(33, 37, 41, .85)),
                url("https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80");
            background-size: cover;
            background-position: center;
            color: white;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
            color: #ddd;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 50px;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        .feature-icon {
            font-size: 45px;
            color: #212529;
        }

        .vehicle-card {
            transition: .3s;
        }

        .vehicle-card:hover {
            transform: translateY(-8px);
        }

        .vehicle-card img {
            height: 220px;
            object-fit: cover;
        }

        footer {
            background: #212529;
            color: white;
        }

        .btn-dark {
            background: #212529;
        }

        .btn-dark:hover {
            background: #343a40;
        }
    </style>

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow">

        <div class="container">

            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-car-front-fill"></i>
                RentRide
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbar">

                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item">
                        <a href="#about" class="nav-link">Keunggulan</a>
                    </li>

                    <li class="nav-item">
                        <a href="#vehicle" class="nav-link">Kendaraan</a>
                    </li>

                    <li class="nav-item ms-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-light">
                            Login
                        </a>
                    </li>

                    <li class="nav-item ms-2">
                        <a href="{{ route('register') }}" class="btn btn-warning">
                            Register
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Hero -->
    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-7">

                    <h1>Rental Kendaraan Mudah & Terpercaya</h1>

                    <p class="mt-4 mb-4">
                        Sewa mobil favoritmu dengan proses cepat, aman,
                        dan harga terbaik. Cocok untuk perjalanan bisnis,
                        liburan, maupun kebutuhan harian.
                    </p>

                    <a href="{{ route('login') }}" class="btn btn-warning btn-lg me-3">
                        Mulai Sekarang
                    </a>

                    <a href="#vehicle" class="btn btn-outline-light btn-lg">
                        Lihat Kendaraan
                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- Keunggulan -->

    <section class="py-5" id="about">

        <div class="container">

            <h2 class="text-center section-title">
                Kenapa Memilih RentRide?
            </h2>

            <div class="row g-4">

                <div class="col-md-3">

                    <div class="card feature-card p-4 text-center h-100">

                        <i class="bi bi-car-front feature-icon"></i>

                        <h5 class="mt-3">Kendaraan Terawat</h5>

                        <p>
                            Semua kendaraan rutin diservis dan selalu dalam kondisi terbaik.
                        </p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card feature-card p-4 text-center h-100">

                        <i class="bi bi-cash-stack feature-icon"></i>

                        <h5 class="mt-3">Harga Terjangkau</h5>

                        <p>
                            Harga kompetitif tanpa biaya tambahan tersembunyi.
                        </p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card feature-card p-4 text-center h-100">

                        <i class="bi bi-lightning-charge feature-icon"></i>

                        <h5 class="mt-3">Booking Cepat</h5>

                        <p>
                            Proses pemesanan kendaraan hanya membutuhkan beberapa menit.
                        </p>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="card feature-card p-4 text-center h-100">

                        <i class="bi bi-shield-check feature-icon"></i>

                        <h5 class="mt-3">Aman & Terpercaya</h5>

                        <p>
                            Ribuan pelanggan telah mempercayakan perjalanan mereka kepada kami.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Kendaraan -->

    <section class="bg-light py-5" id="vehicle">

        <div class="container">

            <h2 class="text-center section-title">
                Kendaraan Populer
            </h2>

            <div class="row g-4">

                @foreach([
                ['Avanza','https://images.unsplash.com/photo-1549399542-7e3f8b79c341'],
                ['Innova','https://images.unsplash.com/photo-1552519507-da3b142c6e3d'],
                ['Brio','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7'],
                ['Fortuner','https://images.unsplash.com/photo-1502877338535-766e1452684a']
                ] as $car)

                <div class="col-lg-3 col-md-6">

                    <div class="card vehicle-card shadow-sm">

                        <img src="{{$car[1]}}?auto=format&fit=crop&w=800&q=80"
                            class="card-img-top">

                        <div class="card-body">

                            <h5>{{$car[0]}}</h5>

                            <p class="text-muted">
                                Mulai dari
                            </p>

                            <h5 class="text-success">
                                Rp300.000 / Hari
                            </h5>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </section>

    <!-- CTA -->

    <section class="py-5">

        <div class="container">

            <div class="bg-dark rounded-4 p-5 text-center text-white">

                <h2>Siap Memulai Perjalanan?</h2>

                <p class="mb-4">
                    Daftar sekarang dan nikmati kemudahan menyewa kendaraan kapan saja.
                </p>

                <a href="{{ route('register') }}" class="btn btn-warning btn-lg">
                    Daftar Sekarang
                </a>

            </div>

        </div>

    </section>

    <footer class="py-4">

        <div class="container text-center">

            <p class="mb-0">
                © {{ date('Y') }} RentRide
            </p>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>