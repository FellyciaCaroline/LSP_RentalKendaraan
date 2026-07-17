@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')

<div class="container">

    <div class="mb-4">

        <a href="{{ route('renter.rental.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

    <div class="row">

        {{-- Informasi Kendaraan --}}
        <div class="col-lg-4 mb-4">

            <div class="card shadow-sm border-0">

                <img src="{{ asset('uploads/vehicles/'.$rental->vehicle->vehicle_photo) }}"
                    class="card-img-top"
                    style="height:250px;object-fit:cover;">

                <div class="card-body">

                    <h4 class="fw-bold">
                        {{ $rental->vehicle->vehicle_name }}
                    </h4>

                    <span class="badge bg-primary mb-3">
                        {{ ucfirst($rental->vehicle->vehicle_type) }}
                    </span>

                    <table class="table table-borderless">

                        <tr>
                            <th>Kota</th>
                            <td>{{ $rental->vehicle->city->city_name }}</td>
                        </tr>

                        <tr>
                            <th>Warna</th>
                            <td>{{ $rental->vehicle->color }}</td>
                        </tr>

                        <tr>
                            <th>Transmisi</th>
                            <td>{{ ucfirst($rental->vehicle->transmission) }}</td>
                        </tr>

                        <tr>
                            <th>Bahan Bakar</th>
                            <td>{{ $rental->vehicle->fuel }}</td>
                        </tr>

                        <tr>
                            <th>Kursi</th>
                            <td>{{ $rental->vehicle->seats }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

        {{-- Detail Rental --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">

                        Detail Pemesanan

                    </h4>

                </div>

                <div class="card-body">

                    <table class="table">

                        <tr>
                            <th width="35%">Tanggal Mulai</th>
                            <td>{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Selesai</th>
                            <td>{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</td>
                        </tr>

                        <tr>
                            <th>Total Hari</th>
                            <td>{{ $rental->total_days }} Hari</td>
                        </tr>

                        <tr>
                            <th>Total Pembayaran</th>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($rental->total_price,0,',','.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Status Pemesanan</th>
                            <td>

                                @if($rental->status=='pending')

                                <span class="badge bg-warning fs-6">
                                    Pending
                                </span>

                                @elseif($rental->status=='approved')

                                <span class="badge bg-primary fs-6">
                                    Approved
                                </span>

                                @elseif($rental->status=='rejected')

                                <span class="badge bg-danger fs-6">
                                    Rejected
                                </span>

                                @elseif($rental->status=='ongoing')

                                <span class="badge bg-success fs-6">
                                    Ongoing
                                </span>

                                @else

                                <span class="badge bg-secondary fs-6">
                                    Finished
                                </span>

                                @endif

                            </td>

                        </tr>

                    </table>

                    <hr>

                    @if($rental->status == 'pending')

                    <div class="alert alert-warning">

                        <i class="bi bi-hourglass-split"></i>

                        Pemesanan Anda sedang menunggu persetujuan admin.

                    </div>

                    @elseif($rental->status == 'approved')

                    <div class="alert alert-success">

                        <i class="bi bi-check-circle-fill"></i>

                        Pemesanan Anda telah disetujui.
                        Silakan lakukan konfirmasi pembayaran.

                    </div>

                    {{-- <a href="{{ route('renter.payment.create',$rental->id) }}"
                        class="btn btn-success">

                        <i class="bi bi-credit-card"></i>

                        Konfirmasi Pembayaran

                    </a> --}}

                    @elseif($rental->status == 'rejected')

                    <div class="alert alert-danger">

                        <i class="bi bi-x-circle-fill"></i>

                        Maaf, pemesanan Anda ditolak oleh admin.

                    </div>

                    @elseif($rental->status == 'ongoing')

                    <div class="alert alert-primary">

                        <i class="bi bi-car-front-fill"></i>

                        Kendaraan sedang dalam masa penyewaan.

                    </div>

                    @elseif($rental->status == 'finished')

                    <div class="alert alert-secondary">

                        <i class="bi bi-check2-all"></i>

                        Penyewaan telah selesai.

                    </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection