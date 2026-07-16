@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">

        <div>

            <h4 class="fw-bold mb-0">
                Verifikasi Pembayaran
            </h4>

            <small class="text-muted">
                Kelola seluruh pembayaran dari penyewa.
            </small>

        </div>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="60">No</th>

                        <th>Penyewa</th>

                        <th>Kendaraan</th>

                        <th>Bank Tujuan</th>

                        <th>Total Bayar</th>

                        <th>Tanggal Transfer</th>

                        <th>Status</th>

                        <th width="100" class="text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($payments as $payment)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <strong>
                                {{ $payment->rental->renter->full_name }}
                            </strong>

                            <br>

                            <small class="text-muted">
                                {{ $payment->rental->renter->user->email }}
                            </small>

                        </td>

                        <td>

                            <strong>
                                {{ $payment->rental->vehicle->vehicle_name }}
                            </strong>

                            <br>

                            <small class="text-muted">
                                {{ ucfirst($payment->rental->vehicle->vehicle_type) }}
                            </small>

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

                            <a href="{{ route('admin.payment.show',$payment->id) }}"
                                class="btn btn-primary btn-sm">

                                <i class="bi bi-eye"></i>

                                Detail

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center py-5 text-muted">

                            <i class="bi bi-credit-card display-6 d-block mb-2"></i>

                            Belum ada data pembayaran.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection