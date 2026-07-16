@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<!-- Header -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h3 class="fw-bold mb-1">
            Selamat Datang, {{ Auth::user()->username }} 👋
        </h3>
        <p class="text-muted mb-0">
            Kelola seluruh aktivitas rental kendaraan melalui dashboard admin.
        </p>
    </div>
</div>

<!-- Statistik -->
<div class="row g-4 mb-4">

    <!-- Akun Pending -->
    <div class="col-lg-3 col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Akun Pending
                    </small>

                    <h2 class="fw-bold text-warning mb-1">
                        {{ $pendingRenters }}
                    </h2>

                    <small class="text-muted">
                        Menunggu verifikasi
                    </small>

                </div>

                <div class="rounded-circle bg-warning bg-opacity-25 p-3">

                    <i class="bi bi-person-fill-exclamation fs-2 text-warning"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Booking -->
    <div class="col-lg-3 col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Booking Pending
                    </small>

                    <h2 class="fw-bold text-primary mb-1">
                        {{ $pendingRentals }}
                    </h2>

                    <small class="text-muted">
                        Menunggu persetujuan
                    </small>

                </div>

                <div class="rounded-circle bg-primary bg-opacity-25 p-3">

                    <i class="bi bi-car-front-fill fs-2 text-primary"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Pembayaran -->
    <div class="col-lg-3 col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Pembayaran Pending
                    </small>

                    <h2 class="fw-bold text-danger mb-1">
                        {{ $pendingPayments }}
                    </h2>

                    <small class="text-muted">
                        Menunggu verifikasi
                    </small>

                </div>

                <div class="rounded-circle bg-danger bg-opacity-25 p-3">

                    <i class="bi bi-credit-card-fill fs-2 text-danger"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Pengumuman -->
    <div class="col-lg-3 col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Total Pengumuman
                    </small>

                    <h2 class="fw-bold text-success mb-1">
                        {{ $totalAnnouncements }}
                    </h2>

                    <small class="text-muted">
                        Telah dipublikasikan
                    </small>

                </div>

                <div class="rounded-circle bg-success bg-opacity-25 p-3">

                    <i class="bi bi-megaphone-fill fs-2 text-success"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="row g-4">

    <!-- Ringkasan Sistem -->
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-bar-chart-fill text-primary me-2"></i>
                    Ringkasan Sistem
                </h5>
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <span>Total Penyewa</span>
                    <strong>{{ $totalRenters }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span>Total Kendaraan</span>
                    <strong>{{ $totalVehicles }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span>Total Kota</span>
                    <strong>{{ $totalCities }}</strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Total Bank Account</span>
                    <strong>{{ $totalBanks }}</strong>
                </div>

            </div>

        </div>

    </div>

    <!-- Kendaraan -->
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-car-front-fill text-primary me-2"></i>
                    Kendaraan
                </h5>
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">

                    <span>
                        🚗 Mobil
                    </span>

                    <strong>
                        {{ $totalCars }}
                    </strong>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>
                        🛵 Motor
                    </span>

                    <strong>
                        {{ $totalMotorcycles }}
                    </strong>

                </div>

                <hr>

                <div class="d-flex justify-content-between">

                    <span class="fw-bold">
                        Total
                    </span>

                    <strong class="text-primary">
                        {{ $totalVehicles }}
                    </strong>

                </div>

            </div>

        </div>

    </div>

    <!-- Pengumuman Terbaru -->
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-megaphone-fill text-warning me-2"></i>
                    Pengumuman Terbaru
                </h5>
            </div>

            <div class="card-body">

                @forelse($latestAnnouncements as $announcement)

                <div class="mb-3">

                    <h6 class="fw-bold mb-1">
                        {{ $announcement->title }}
                    </h6>

                    <small class="text-muted">

                        {{ $announcement->created_at->format('d M Y') }}

                    </small>

                </div>

                @if(!$loop->last)
                <hr>
                @endif

                @empty

                <p class="text-muted mb-0">
                    Belum ada pengumuman.
                </p>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection