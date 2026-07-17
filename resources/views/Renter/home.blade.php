@extends('layouts.app')

@section('title','Home')

@section('content')

<div class="card shadow-sm mb-4">

    <div class="card-body">

        <h3 class="fw-bold">

            Halo, {{ auth()->user()->username }} 👋

        </h3>

        <p class="text-muted mb-2">

            Selamat datang di RentRide.

        </p>

        <h6>

            Status Verifikasi :

            @if($renter->verification_status=='approved')

            <span class="badge bg-success">

                Approved

            </span>

            @elseif($renter->verification_status=='pending')

            <span class="badge bg-warning text-dark">

                Pending

            </span>

            @else

            <span class="badge bg-danger">

                Rejected

            </span>

            @endif

        </h6>

    </div>

</div>

<div class="row g-4">

    <div class="col-md-3">

        <a href="{{ route('renter.vehicle.index') }}"
            class="text-decoration-none text-dark">

            <div class="card shadow-sm h-100 menu-card">

                <div class="card-body text-center">

                    <i class="bi bi-car-front-fill display-4 text-primary"></i>

                    <h5 class="mt-3">
                        Sewa Kendaraan
                    </h5>

                    <p class="text-muted small">
                        Cari kendaraan yang tersedia.
                    </p>

                </div>

            </div>

        </a>

    </div>

    <div class="col-md-3">

        <a href="{{ route('renter.rental.index') }}"
            class="text-decoration-none text-dark">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-journal-text display-4 text-success"></i>

                    <h5 class="mt-3">

                        Pesanan Saya

                    </h5>

                    <p class="text-muted small">

                        Lihat status pemesanan.

                    </p>

                </div>

            </div>

        </a>

    </div>

    <div class="col-md-3">

        <a href="{{ route('renter.uppayment.index') }}"
            class="text-decoration-none text-dark">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-credit-card-fill display-4 text-warning"></i>

                    <h5 class="mt-3">

                        Pembayaran

                    </h5>

                    <p class="text-muted small">

                        Upload bukti pembayaran.

                    </p>

                </div>

            </div>

        </a>

    </div>

    <div class="col-md-3">

        <a href="{{ route('renter.payment.index') }}"
            class="text-decoration-none text-dark">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-credit-card-fill display-4 text-warning"></i>

                    <h5 class="mt-3">

                        Riwayat Pembayaran

                    </h5>

                    <p class="text-muted small">

                        Lihat riwayat pembayaran.

                    </p>

                </div>

            </div>

        </a>

    </div>

    <div class="col-md-3">

        <a href="{{ route('renter.announcement.index') }}"
            class="text-decoration-none text-dark">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-megaphone-fill display-4 text-danger"></i>

                    <h5 class="mt-3">

                        Pengumuman

                    </h5>

                    <p class="text-muted small">

                        Informasi terbaru.

                    </p>

                </div>

            </div>

    </div>

    </a>

</div>

<div class="mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="fw-bold">
            <i class="bi bi-megaphone-fill text-warning"></i>
            Pengumuman Terbaru
        </h4>

    </div>

    @forelse($announcements as $announcement)

    <div class="card shadow-sm border-0 mb-3">

        <div class="card-body">

            <h5 class="fw-bold">

                {{ $announcement->title }}

            </h5>

            <small class="text-muted">

                {{ $announcement->created_at->format('d M Y') }}

            </small>

            <hr>

            <p class="mb-0">

                {{ \Illuminate\Support\Str::limit($announcement->content, 120) }}

            </p>

        </div>

    </div>

    @empty

    <div class="alert alert-info">

        Belum ada pengumuman.

    </div>

    @endforelse

</div>

@endsection