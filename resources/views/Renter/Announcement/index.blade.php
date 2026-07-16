@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-megaphone-fill text-warning"></i>
                Pengumuman
            </h3>

            <p class="text-muted mb-0">
                Informasi terbaru dari admin rental kendaraan.
            </p>
        </div>

        <a href="{{ route('renter.home') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

    @forelse($announcements as $announcement)

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <h4 class="fw-bold mb-1">

                        {{ $announcement->title }}

                    </h4>

                    <small class="text-muted">

                        <i class="bi bi-calendar-event"></i>

                        {{ $announcement->created_at->format('d F Y') }}

                    </small>

                </div>

                <span class="badge bg-primary">
                    Pengumuman
                </span>

            </div>

            <hr>

            <p class="mb-0" style="white-space: pre-line;">

                {{ $announcement->content }}

            </p>

        </div>

    </div>

    @empty

    <div class="card shadow-sm border-0">

        <div class="card-body text-center py-5">

            <i class="bi bi-megaphone display-3 text-secondary"></i>

            <h4 class="mt-3">
                Belum Ada Pengumuman
            </h4>

            <p class="text-muted mb-0">
                Saat ini admin belum membuat pengumuman.
            </p>

        </div>

    </div>

    @endforelse

</div>

@endsection