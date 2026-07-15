@extends('layouts.app')

@section('title','Sewa Kendaraan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold mb-1">
            Sewa Kendaraan
        </h3>

        <p class="text-muted mb-0">
            Pilih kendaraan yang sesuai dengan kebutuhan Anda.
        </p>
    </div>

</div>

{{-- Filter --}}

<div class="card shadow-sm mb-4">

    <div class="card-body">

        <form method="GET" action="{{ route('renter.vehicle.index') }}">

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Kota
                    </label>

                    <select
                        name="city"
                        class="form-select">

                        <option value="">
                            Semua Kota
                        </option>

                        @foreach($cities as $city)

                        <option
                            value="{{ $city->id }}"
                            {{ request('city')==$city->id ? 'selected':'' }}>

                            {{ $city->city_name }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">

                        Jenis Kendaraan

                    </label>

                    <select
                        name="type"
                        class="form-select">

                        <option value="">

                            Semua

                        </option>

                        <option
                            value="car"
                            {{ request('type')=='car'?'selected':'' }}>

                            Mobil

                        </option>

                        <option
                            value="motorcycle"
                            {{ request('type')=='motorcycle'?'selected':'' }}>

                            Motor

                        </option>

                    </select>

                </div>

                <div class="col-md-4 d-flex align-items-end mb-3">

                    <button class="btn btn-primary w-100">

                        <i class="bi bi-search"></i>

                        Cari Kendaraan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- Vehicle Card --}}

<div class="row">

    @forelse($vehicles as $vehicle)

    <div class="col-lg-4 col-md-6 mb-4">

        <div class="card shadow-sm h-100 border-0 vehicle-card">

            <img
                src="{{ asset('uploads/vehicles/'.$vehicle->vehicle_photo) }}"
                class="card-img-top"
                style="height:220px;object-fit:cover;">

            <div class="card-body">

                <h5 class="fw-bold">

                    {{ $vehicle->vehicle_name }}

                </h5>

                <div class="mb-2">

                    <span class="badge bg-primary">

                        {{ ucfirst($vehicle->vehicle_type) }}

                    </span>

                </div>

                <p class="mb-1">

                    <i class="bi bi-geo-alt"></i>

                    {{ $vehicle->city->city_name }}

                </p>

                <p class="mb-1">

                    <i class="bi bi-gear"></i>

                    {{ ucfirst($vehicle->transmission) }}

                </p>

                <p class="mb-1">

                    <i class="bi bi-people"></i>

                    {{ $vehicle->seats }} Kursi

                </p>

                <p class="mb-1">

                    <i class="bi bi-fuel-pump"></i>

                    {{ $vehicle->fuel }}

                </p>

                <hr>

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">

                            Harga / Hari

                        </small>

                        <h5 class="text-primary fw-bold">

                            Rp {{ number_format($vehicle->price,0,',','.') }}

                        </h5>

                    </div>

                    <a
                        href="{{ route('renter.vehicle.show',$vehicle->id) }}"
                        class="btn btn-primary">

                        Detail

                    </a>

                </div>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">

        <div class="alert alert-warning text-center">

            Tidak ada kendaraan yang tersedia.

        </div>

    </div>

    @endforelse

</div>

@if(method_exists($vehicles,'links'))

<div class="mt-3">

    {{ $vehicles->links() }}

</div>

@endif

@endsection

@push('scripts')

<style>
    .vehicle-card {

        transition: .3s;

    }

    .vehicle-card:hover {

        transform: translateY(-8px);

        box-shadow: 0 1rem 2rem rgba(0, 0, 0, .15) !important;

    }

    .card-img-top {

        border-top-left-radius: 12px;

        border-top-right-radius: 12px;

    }
</style>

@endpush