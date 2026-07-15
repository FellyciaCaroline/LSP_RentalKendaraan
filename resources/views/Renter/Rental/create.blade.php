@extends('layouts.app')

@section('title', 'Form Penyewaan')

@section('content')

<div class="container">

    <div class="row">

        {{-- Informasi Kendaraan --}}
        <div class="col-lg-4 mb-4">

            <div class="card shadow-sm border-0">

                <img src="{{ asset('uploads/vehicles/' . $vehicle->vehicle_photo) }}"
                    class="card-img-top"
                    style="height:250px; object-fit:cover;">

                <div class="card-body">

                    <h4 class="fw-bold">
                        {{ $vehicle->vehicle_name }}
                    </h4>

                    <span class="badge bg-primary mb-3">
                        {{ ucfirst($vehicle->vehicle_type) }}
                    </span>

                    <table class="table table-sm table-borderless">

                        <tr>
                            <th>Kota</th>
                            <td>{{ $vehicle->city->city_name }}</td>
                        </tr>

                        <tr>
                            <th>Warna</th>
                            <td>{{ $vehicle->color }}</td>
                        </tr>

                        <tr>
                            <th>Transmisi</th>
                            <td>{{ ucfirst($vehicle->transmission) }}</td>
                        </tr>

                        <tr>
                            <th>Bahan Bakar</th>
                            <td>{{ $vehicle->fuel }}</td>
                        </tr>

                        <tr>
                            <th>Kursi</th>
                            <td>{{ $vehicle->seats }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

        {{-- Form Rental --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">
                        Form Penyewaan Kendaraan
                    </h4>

                </div>

                <div class="card-body">

                    <form
                        id="rentalForm"
                        action="{{ route('renter.rental.store') }}"
                        method="POST"
                        data-price="{{ $vehicle->price }}">

                        @csrf

                        <input type="hidden"
                            name="vehicle_id"
                            value="{{ $vehicle->id }}">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Tanggal Mulai
                                </label>

                                <input
                                    type="date"
                                    class="form-control @error('start_date') is-invalid @enderror"
                                    name="start_date"
                                    id="start_date"
                                    value="{{ old('start_date') }}"
                                    required>

                                @error('start_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Tanggal Selesai
                                </label>

                                <input
                                    type="date"
                                    class="form-control @error('end_date') is-invalid @enderror"
                                    name="end_date"
                                    id="end_date"
                                    value="{{ old('end_date') }}"
                                    required>

                                @error('end_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                        </div>

                        <hr>

                        <div class="row text-center">

                            <div class="col-md-4">

                                <h6>Harga / Hari</h6>

                                <h5 class="text-primary">

                                    Rp {{ number_format($vehicle->price,0,',','.') }}

                                </h5>

                            </div>

                            <div class="col-md-4">

                                <h6>Total Hari</h6>

                                <h5 id="total_days">

                                    0 Hari

                                </h5>

                            </div>

                            <div class="col-md-4">

                                <h6>Total Harga</h6>

                                <h5 class="text-success" id="total_price">

                                    Rp 0

                                </h5>

                            </div>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('renter.vehicle.show', $vehicle->id) }}"
                                class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>
                                Kembali

                            </a>

                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-check-circle"></i>

                                Ajukan Penyewaan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');

        const totalDays = document.getElementById('total_days');
        const totalPrice = document.getElementById('total_price');

        const form = document.getElementById('rentalForm');

        const pricePerDay = Number(form.dataset.price);

        function calculateRental() {

            if (startDate.value && endDate.value) {

                const start = new Date(startDate.value);
                const end = new Date(endDate.value);

                const diff = (end - start) / (1000 * 60 * 60 * 24);

                if (diff > 0) {

                    totalDays.textContent = diff + " Hari";

                    const total = diff * pricePerDay;

                    totalPrice.textContent = "Rp " + total.toLocaleString('id-ID');

                } else {

                    totalDays.textContent = "0 Hari";
                    totalPrice.textContent = "Rp 0";

                }
            }
        }

        startDate.addEventListener('change', calculateRental);
        endDate.addEventListener('change', calculateRental);

    });
</script>

@endsection