@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')

<div class="container">

    <div class="mb-4">
        <a href="{{ route('renter.payment.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="row">

        {{-- Informasi Kendaraan --}}
        <div class="col-lg-4">

            <div class="card shadow-sm border-0 mb-4">

                <img src="{{ asset('uploads/vehicles/'.$payment->rental->vehicle->vehicle_photo) }}"
                    class="card-img-top"
                    style="height:230px; object-fit:cover;">

                <div class="card-body">

                    <h4 class="fw-bold">
                        {{ $payment->rental->vehicle->vehicle_name }}
                    </h4>

                    <span class="badge bg-primary mb-3">
                        {{ ucfirst($payment->rental->vehicle->vehicle_type) }}
                    </span>

                    <table class="table table-borderless mb-0">

                        <tr>
                            <th>Kota</th>
                            <td>{{ $payment->rental->vehicle->city->city_name }}</td>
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

        </div>

        {{-- Detail Pembayaran --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        Detail Pembayaran
                    </h5>

                </div>

                <div class="card-body">

                    <table class="table">

                        <tr>
                            <th width="35%">Bank Tujuan</th>
                            <td>{{ $payment->bankAccount->bank_name }}</td>
                        </tr>

                        <tr>
                            <th>Nomor Rekening</th>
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
                            <td>
                                {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Nominal Transfer</th>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($payment->amount,0,',','.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>

                                @if($payment->status == 'pending')

                                <span class="badge bg-warning fs-6">
                                    Pending
                                </span>

                                @elseif($payment->status == 'approved')

                                <span class="badge bg-success fs-6">
                                    Approved
                                </span>

                                @else

                                <span class="badge bg-danger fs-6">
                                    Rejected
                                </span>

                                @endif

                            </td>
                        </tr>

                    </table>

                    <hr>

                    <h5 class="fw-bold mb-3">

                        Bukti Transfer

                    </h5>

                    <div class="text-center">

                        <img src="{{ asset('uploads/payments/'.$payment->proof_image) }}"
                            class="img-fluid rounded border shadow-sm"
                            style="max-height:350px; cursor:pointer;"
                            data-bs-toggle="modal"
                            data-bs-target="#proofModal">

                        <small class="d-block text-muted mt-2">
                            Klik gambar untuk memperbesar
                        </small>

                    </div>

                    <hr>

                    @if($payment->status == 'pending')

                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-hourglass-split"></i>

                        Pembayaran Anda sedang menunggu verifikasi admin.

                    </div>

                    @elseif($payment->status == 'approved')

                    <div class="alert alert-success mb-0">

                        <i class="bi bi-check-circle-fill"></i>

                        Pembayaran telah diverifikasi. Terima kasih.

                    </div>

                    @else

                    <div class="alert alert-danger mb-0">

                        <i class="bi bi-x-circle-fill"></i>

                        Pembayaran ditolak. Silakan hubungi admin atau lakukan konfirmasi ulang.

                    </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Modal Bukti Transfer -->
<div class="modal fade" id="proofModal" tabindex="-1">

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