@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Riwayat Pembayaran
            </h3>

            <p class="text-muted mb-0">
                Seluruh konfirmasi pembayaran yang telah Anda lakukan.
            </p>

        </div>

    </div>

    @if($payments->isEmpty())

    <div class="card shadow-sm border-0">

        <div class="card-body text-center py-5">

            <i class="bi bi-credit-card display-3 text-secondary"></i>

            <h4 class="mt-3">
                Belum Ada Pembayaran
            </h4>

            <p class="text-muted">
                Anda belum pernah melakukan konfirmasi pembayaran.
            </p>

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

                        <th>Bank Tujuan</th>

                        <th>Nominal</th>

                        <th>Tanggal Transfer</th>

                        <th>Status</th>

                        <th class="text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($payments as $payment)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            <div class="d-flex align-items-center">

                                <img src="{{ asset('uploads/vehicles/'.$payment->rental->vehicle->vehicle_photo) }}"
                                    width="80"
                                    height="60"
                                    class="rounded me-3"
                                    style="object-fit:cover;">

                                <div>

                                    <strong>

                                        {{ $payment->rental->vehicle->vehicle_name }}

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        {{ ucfirst($payment->rental->vehicle->vehicle_type) }}

                                    </small>

                                </div>

                            </div>

                        </td>

                        <td>

                            {{ $payment->bankAccount->bank_name }}

                            <br>

                            <small class="text-muted">

                                {{ $payment->bankAccount->account_number }}

                            </small>

                        </td>

                        <td class="fw-bold text-success">

                            Rp {{ number_format($payment->amount,0,',','.') }}

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}

                        </td>

                        <td>

                            @if($payment->status=='pending')

                            <span class="badge bg-warning">

                                Pending

                            </span>

                            @elseif($payment->status=='approved')

                            <span class="badge bg-success">

                                Approved

                            </span>

                            @else

                            <span class="badge bg-danger">

                                Rejected

                            </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a href="{{ route('renter.payment.show',$payment->id) }}"
                                class="btn btn-outline-primary btn-sm">

                                <i class="bi bi-eye"></i>

                                Detail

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