@extends('layouts.app')

@section('title', 'Detail Kendaraan')

@section('content')

<div class="mb-4">

    <a href="{{ route('renter.vehicle.index') }}" class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="card shadow border-0">

    <div class="row g-0">

        <div class="col-md-6">

            <img
                src="{{ asset('uploads/vehicles/'.$vehicle->vehicle_photo) }}"
                class="img-fluid rounded-start w-100"
                style="height:500px; object-fit:cover;">

        </div>

        <div class="col-md-6">

            <div class="card-body p-4">

                <span class="badge bg-primary mb-2">

                    {{ ucfirst($vehicle->vehicle_type) }}

                </span>

                <h2 class="fw-bold">

                    {{ $vehicle->vehicle_name }}

                </h2>

                <hr>

                <table class="table table-borderless">

                    <tr>
                        <th width="180">Kota</th>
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
                        <th>Jumlah Kursi</th>
                        <td>{{ $vehicle->seats }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>

                        <td>

                            @if($vehicle->status=='available')

                            <span class="badge bg-success">

                                Available

                            </span>

                            @else

                            <span class="badge bg-danger">

                                Rented

                            </span>

                            @endif

                        </td>

                    </tr>

                </table>

                <hr>

                <h3 class="text-primary fw-bold">

                    Rp {{ number_format($vehicle->price,0,',','.') }}

                    <small class="fs-6 text-muted">

                        / hari

                    </small>

                </h3>

                <div class="d-grid mt-4">

                    @if($vehicle->status == 'available')

                    <a href="{{ route('renter.rental.create',$vehicle->id) }}"
                        class="btn btn-primary btn-lg">

                        <i class="bi bi-calendar-check"></i>

                        Pesan Sekarang

                    </a>

                    @else

                    <button
                        class="btn btn-secondary btn-lg"
                        disabled>

                        Kendaraan Sedang Disewa

                    </button>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection