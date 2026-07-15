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

        <a href="{{ route('renter.vehicle.index') }}"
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

        <a href="{{ route('renter.vehicle.index') }}"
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

        <a href="{{ route('renter.vehicle.index') }}"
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

<div class="card shadow-sm mt-5">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            <i class="bi bi-megaphone"></i>

            Pengumuman Terbaru

        </h5>

    </div>

    <div class="card-body">

        @forelse($announcements as $announcement)

        <div class="mb-3">

            <h6 class="fw-bold">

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

@endsection