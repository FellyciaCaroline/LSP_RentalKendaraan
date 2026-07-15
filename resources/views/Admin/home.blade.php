@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<div class="row g-4">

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
                        Menunggu verifikasi akun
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
                        Belum diverifikasi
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
                        Pengumuman aktif
                    </small>

                </div>

                <div class="rounded-circle bg-success bg-opacity-25 p-3">

                    <i class="bi bi-megaphone-fill fs-2 text-success"></i>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection