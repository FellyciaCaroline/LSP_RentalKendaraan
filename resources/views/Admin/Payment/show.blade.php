@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.payment.index') }}" class="btn btn-secondary">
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

                    <img src="{{ asset('uploads/ktp/'.$payment->rental->renter->ktp_photo) }}"
                        class="img-fluid rounded border shadow-sm"
                        style="max-height:250px; cursor:pointer;"
                        data-bs-toggle="modal"
                        data-bs-target="#ktpModal">

                    <small class="d-block text-muted mt-2">
                        Klik gambar untuk memperbesar
                    </small>

                </div>

                <hr>

                <table class="table table-borderless">

                    <tr>
                        <th width="35%">Nama</th>
                        <td>{{ $payment->rental->renter->full_name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $payment->rental->renter->user->email }}</td>
                    </tr>

                    <tr>
                        <th>No HP</th>
                        <td>{{ $payment->rental->renter->phone }}</td>
                    </tr>

                    <tr>
                        <th>NIK</th>
                        <td>{{ $payment->rental->renter->nik }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $payment->rental->renter->address }}</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    {{-- Detail Pembayaran --}}
    <div class="col-lg-8">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    Detail Pembayaran
                </h5>
            </div>

            <div class="card-body">

                <div class="row mb-4">

                    <div class="col-md-4">

                        <img src="{{ asset('uploads/vehicles/'.$payment->rental->vehicle->vehicle_photo) }}"
                            class="img-fluid rounded border">

                    </div>

                    <div class="col-md-8">

                        <h4 class="fw-bold">
                            {{ $payment->rental->vehicle->vehicle_name }}
                        </h4>

                        <span class="badge bg-primary mb-3">
                            {{ ucfirst($payment->rental->vehicle->vehicle_type) }}
                        </span>

                        <table class="table table-borderless">

                            <tr>
                                <th>Kota</th>
                                <td>{{ $payment->rental->vehicle->city->city_name }}</td>
                            </tr>

                            <tr>
                                <th>Transmisi</th>
                                <td>{{ ucfirst($payment->rental->vehicle->transmission) }}</td>
                            </tr>

                            <tr>
                                <th>Warna</th>
                                <td>{{ $payment->rental->vehicle->color }}</td>
                            </tr>

                            <tr>
                                <th>Total Hari</th>
                                <td>{{ $payment->rental->total_days }} Hari</td>
                            </tr>

                            <tr>
                                <th>Total Bayar</th>
                                <td class="fw-bold text-success">
                                    Rp {{ number_format($payment->amount,0,',','.') }}
                                </td>
                            </tr>

                        </table>

                    </div>

                </div>

                <hr>

                <table class="table">

                    <tr>
                        <th width="30%">Bank Tujuan</th>
                        <td>{{ $payment->bankAccount->bank_name }}</td>
                    </tr>

                    <tr>
                        <th>No Rekening</th>
                        <td>{{ $payment->bankAccount->account_number }}</td>
                    </tr>

                    <tr>
                        <th>Atas Nama</th>
                        <td>{{ $payment->bankAccount->account_holder_name }}</td>
                    </tr>

                    <tr>
                        <th>Nama Pengirim</th>
                        <td>{{ $payment->sender_name }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Transfer</th>
                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>

                        <td>

                            @if($payment->status == 'pending')
                            <span class="badge bg-warning fs-6">Pending</span>

                            @elseif($payment->status == 'approved')
                            <span class="badge bg-success fs-6">Approved</span>

                            @else
                            <span class="badge bg-danger fs-6">Rejected</span>

                            @endif

                        </td>

                    </tr>

                </table>

                <hr>

                <h5 class="fw-bold mb-3">
                    Bukti Transfer
                </h5>

                <div class="text-center mb-4">

                    <img src="{{ asset('uploads/payments/'.$payment->proof_image) }}"
                        class="img-fluid rounded border shadow-sm"
                        style="max-height:300px; cursor:pointer;"
                        data-bs-toggle="modal"
                        data-bs-target="#paymentModal">

                    <small class="d-block text-muted mt-2">
                        Klik gambar untuk memperbesar
                    </small>

                </div>

                @if($payment->status == 'pending')

                <div class="d-flex justify-content-end gap-2">

                    <form action="{{ route('admin.payment.reject',$payment->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <button class="btn btn-danger">

                            <i class="bi bi-x-circle"></i>

                            Reject

                        </button>

                    </form>

                    <form action="{{ route('admin.payment.approve',$payment->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <button class="btn btn-success">

                            <i class="bi bi-check-circle"></i>

                            Approve

                        </button>

                    </form>

                </div>

                @elseif($payment->status == 'approved')

                <div class="alert alert-success mb-0">

                    <i class="bi bi-check-circle-fill"></i>

                    Pembayaran telah diverifikasi. Status penyewaan berubah menjadi <strong>Ongoing</strong>.

                </div>

                @else

                <div class="alert alert-danger mb-0">

                    <i class="bi bi-x-circle-fill"></i>

                    Pembayaran ditolak. Penyewa dapat mengirim ulang bukti pembayaran.

                </div>

                @endif

            </div>

        </div>

    </div>

</div>

{{-- Modal Foto KTP --}}
<div class="modal fade" id="ktpModal" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Foto KTP Penyewa
                </h5>

                <button class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center">

                <img src="{{ asset('uploads/ktp/'.$payment->rental->renter->ktp_photo) }}"
                    class="img-fluid rounded">

            </div>

        </div>

    </div>

</div>

{{-- Modal Bukti Transfer --}}
<div class="modal fade" id="paymentModal" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Bukti Transfer
                </h5>

                <button class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center">

                <img src="{{ asset('uploads/payments/'.$payment->proof_image) }}"
                    class="img-fluid rounded">

            </div>

        </div>

    </div>

</div>

@endsection