@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')

<div class="container">

    <div class="mb-4">
        <a href="{{ route('renter.rental.show', $rental->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="row">

        {{-- Informasi Rental --}}
        <div class="col-lg-4 mb-4">

            <div class="card shadow-sm border-0">

                <img src="{{ asset('uploads/vehicles/'.$rental->vehicle->vehicle_photo) }}"
                    class="card-img-top"
                    style="height:220px;object-fit:cover;">

                <div class="card-body">

                    <h4 class="fw-bold">
                        {{ $rental->vehicle->vehicle_name }}
                    </h4>

                    <span class="badge bg-primary mb-3">
                        {{ ucfirst($rental->vehicle->vehicle_type) }}
                    </span>

                    <table class="table table-borderless">

                        <tr>
                            <th>Total Hari</th>
                            <td>{{ $rental->total_days }} Hari</td>
                        </tr>

                        <tr>
                            <th>Total Bayar</th>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($rental->total_price,0,',','.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Tanggal</th>
                            <td>
                                {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}
                                <br>
                                s/d
                                <br>
                                {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
                            </td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

        {{-- Form --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        Form Konfirmasi Pembayaran
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('renter.payment.store') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <input type="hidden"
                            name="rental_id"
                            value="{{ $rental->id }}">

                        <div class="mb-3">

                            <label class="form-label">
                                Rekening Tujuan
                            </label>

                            <select
                                name="bank_account_id"
                                class="form-select @error('bank_account_id') is-invalid @enderror">

                                <option value="">
                                    -- Pilih Rekening --
                                </option>

                                @foreach($bankAccounts as $bank)

                                <option value="{{ $bank->id }}">

                                    {{ $bank->bank_name }}

                                    -

                                    {{ $bank->account_number }}

                                    a.n

                                    {{ $bank->account_holder_name }}

                                </option>

                                @endforeach

                            </select>

                            @error('bank_account_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Pengirim
                            </label>

                            <input
                                type="text"
                                name="sender_name"
                                value="{{ old('sender_name') }}"
                                class="form-control @error('sender_name') is-invalid @enderror">

                            @error('sender_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Tanggal Transfer
                            </label>

                            <input
                                type="date"
                                name="payment_date"
                                value="{{ old('payment_date', date('Y-m-d')) }}"
                                class="form-control @error('payment_date') is-invalid @enderror">

                            @error('payment_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Upload Bukti Transfer
                            </label>

                            <input
                                type="file"
                                name="proof_image"
                                class="form-control @error('proof_image') is-invalid @enderror"
                                accept="image/*"
                                onchange="previewImage(event)">

                            @error('proof_image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        <div class="mb-3 text-center">

                            <img id="preview"
                                src=""
                                class="img-fluid rounded border d-none"
                                style="max-height:300px;">

                        </div>

                        <button class="btn btn-success">

                            <i class="bi bi-check-circle"></i>

                            Kirim Konfirmasi Pembayaran

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    function previewImage(event) {

        let image = document.getElementById('preview');

        image.src = URL.createObjectURL(event.target.files[0]);

        image.classList.remove('d-none');

    }
</script>

@endsection