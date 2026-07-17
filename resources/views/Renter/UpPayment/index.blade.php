@extends('layouts.app')

@section('title', 'Status Pemesanan')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                Konfirmasi Pembayaran
            </h3>
            <p class="text-muted mb-0">
                Silahkan konfirmasi pembayaran Anda dengan mengunggah bukti pembayaran.
            </p>
        </div>

        {{-- <a href="{{ route('renter.vehicle.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Sewa Kendaraan
        </a> --}}

    </div>

    @if($rentals->isEmpty())

    <div class="card shadow-sm border-0">

        <div class="card-body text-center py-5">

            <i class="bi bi-car-front display-3 text-secondary"></i>

            <h4 class="mt-3">
                Belum Ada Pemesanan
            </h4>

            <p class="text-muted">
                Anda belum pernah melakukan penyewaan kendaraan.
            </p>

            <a href="{{ route('renter.vehicle.index') }}"
                class="btn btn-primary">

                Cari Kendaraan

            </a>

        </div>

    </div>

    @else

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>No</th>

                        <th>Kendaraan</th>

                        <th>Tanggal Sewa</th>

                        <th>Total Hari</th>

                        <th>Total Harga</th>

                        <th>Status</th>

                        <th class="text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($rentals as $rental)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <div class="d-flex align-items-center">

                                <img src="{{ asset('uploads/vehicles/'.$rental->vehicle->vehicle_photo) }}"
                                    width="80"
                                    height="60"
                                    class="rounded me-3"
                                    style="object-fit:cover;">

                                <div>

                                    <strong>

                                        {{ $rental->vehicle->vehicle_name }}

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        {{ ucfirst($rental->vehicle->vehicle_type) }}

                                    </small>

                                </div>

                            </div>

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}

                            <br>

                            <small class="text-muted">

                                s/d

                                {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}

                            </small>

                        </td>

                        <td>

                            {{ $rental->total_days }} Hari

                        </td>

                        <td>

                            Rp {{ number_format($rental->total_price,0,',','.') }}

                        </td>

                        <td>

                            @if($rental->status=='pending')

                            <span class="badge bg-warning">
                                Pending
                            </span>

                            @elseif($rental->status=='approved')

                            <span class="badge bg-primary">
                                Approved
                            </span>

                            @elseif($rental->status=='rejected')

                            <span class="badge bg-danger">
                                Rejected
                            </span>

                            @elseif($rental->status=='ongoing')

                            <span class="badge bg-success">
                                Ongoing
                            </span>

                            @else

                            <span class="badge bg-secondary">
                                Finished
                            </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a href="{{ route('renter.payment.create',$rental->id) }}"
                                class="btn btn-success">

                                <i class="bi bi-credit-card"></i>

                                Konfirmasi Pembayaran

                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    @endif

</div>

@endsection