@extends('layouts.admin')

@section('title', 'Detail Pemesanan')

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.rental.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>
</div>

<div class="row">

    {{-- Data Penyewa --}}
    <div class="col-lg-4">

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Data Penyewa</h5>
            </div>

            <div class="card-body">

                <div class="text-center mb-4">

                    <h6 class="fw-bold mb-3">
                        Foto KTP
                    </h6>

                    <img src="{{ asset('uploads/ktp/' . $rental->renter->ktp_photo) }}"
                        class="img-fluid rounded border shadow-sm"
                        style="max-height:260px; cursor:pointer;"
                        data-bs-toggle="modal"
                        data-bs-target="#ktpModal">

                </div>

                <hr>

                <table class="table table-borderless">

                    <tr>
                        <th width="40%">Nama</th>
                        <td>{{ $rental->renter->full_name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $rental->renter->user->email }}</td>
                    </tr>

                    <tr>
                        <th>No HP</th>
                        <td>{{ $rental->renter->phone }}</td>
                    </tr>

                    <tr>
                        <th>NIK</th>
                        <td>{{ $rental->renter->nik }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $rental->renter->address }}</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    {{-- Detail Rental --}}
    <div class="col-lg-8">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">
                    Detail Pemesanan
                </h5>

            </div>

            <div class="card-body">

                <div class="row mb-4">

                    <div class="col-md-4">

                        <img src="{{ asset('uploads/vehicles/'.$rental->vehicle->vehicle_photo) }}"
                            class="img-fluid rounded border">

                    </div>

                    <div class="col-md-8">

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
                                <th>Transmisi</th>
                                <td>{{ ucfirst($rental->vehicle->transmission) }}</td>
                            </tr>

                            <tr>
                                <th>Warna</th>
                                <td>{{ $rental->vehicle->color }}</td>
                            </tr>

                            <tr>
                                <th>Bahan Bakar</th>
                                <td>{{ $rental->vehicle->fuel }}</td>
                            </tr>

                            <tr>
                                <th>Kursi</th>
                                <td>{{ $rental->vehicle->seats }}</td>
                            </tr>

                            <tr>
                                <th>Harga / Hari</th>
                                <td>
                                    Rp {{ number_format($rental->vehicle->price,0,',','.') }}
                                </td>
                            </tr>

                        </table>

                    </div>

                </div>

                <hr>

                <table class="table">

                    <tr>
                        <th width="30%">Tanggal Mulai</th>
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
                        <th>Status</th>

                        <td>

                            @switch($rental->status)

                            @case('pending')
                            <span class="badge bg-warning fs-6">Pending</span>
                            @break

                            @case('approved')
                            <span class="badge bg-primary fs-6">Approved</span>
                            @break

                            @case('rejected')
                            <span class="badge bg-danger fs-6">Rejected</span>
                            @break

                            @case('ongoing')
                            <span class="badge bg-success fs-6">Ongoing</span>
                            @break

                            @default
                            <span class="badge bg-secondary fs-6">Finished</span>

                            @endswitch

                        </td>

                    </tr>

                </table>

                <hr>

                @if($rental->status == 'pending')

                <div class="d-flex justify-content-end gap-2">

                    <form action="{{ route('admin.rental.reject',$rental->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <button class="btn btn-danger">

                            <i class="bi bi-x-circle"></i>

                            Reject

                        </button>

                    </form>

                    <form action="{{ route('admin.rental.approve',$rental->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <button class="btn btn-success">

                            <i class="bi bi-check-circle"></i>

                            Approve

                        </button>

                    </form>

                </div>

                @elseif($rental->status == 'approved')

                <div class="alert alert-success mb-0">

                    <i class="bi bi-check-circle-fill"></i>

                    Pemesanan telah disetujui.

                </div>

                @elseif($rental->status == 'rejected')

                <div class="alert alert-danger mb-0">

                    <i class="bi bi-x-circle-fill"></i>

                    Pemesanan telah ditolak.

                </div>

                @elseif($rental->status == 'ongoing')

                <div class="alert alert-primary mb-0">

                    <i class="bi bi-car-front-fill"></i>

                    Kendaraan sedang disewa.

                </div>

                @else

                <div class="alert alert-secondary mb-0">

                    <i class="bi bi-check2-all"></i>

                    Penyewaan telah selesai.

                </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection