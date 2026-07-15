@extends('layouts.admin')

@section('title', 'Edit Kendaraan')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h4 class="fw-bold mb-0">
                    Edit Kendaraan
                </h4>

                <small class="text-muted">
                    Perbarui informasi kendaraan.
                </small>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.vehicle.update', $vehicle->id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Kota --}}
                    <div class="mb-3">

                        <label class="form-label">Kota</label>

                        <select name="city_id"
                            class="form-select @error('city_id') is-invalid @enderror">

                            @foreach($cities as $city)

                            <option value="{{ $city->id }}"
                                {{ old('city_id', $vehicle->city_id) == $city->id ? 'selected' : '' }}>

                                {{ $city->city_name }}

                            </option>

                            @endforeach

                        </select>

                        @error('city_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Jenis Kendaraan --}}
                    <div class="mb-3">

                        <label class="form-label">Jenis Kendaraan</label>

                        <select name="vehicle_type"
                            class="form-select @error('vehicle_type') is-invalid @enderror">

                            <option value="car"
                                {{ old('vehicle_type', $vehicle->vehicle_type) == 'car' ? 'selected' : '' }}>
                                Mobil
                            </option>

                            <option value="motorcycle"
                                {{ old('vehicle_type', $vehicle->vehicle_type) == 'motorcycle' ? 'selected' : '' }}>
                                Motor
                            </option>

                        </select>

                    </div>

                    {{-- Nama Kendaraan --}}
                    <div class="mb-3">

                        <label class="form-label">Nama Kendaraan</label>

                        <input
                            type="text"
                            name="vehicle_name"
                            class="form-control @error('vehicle_name') is-invalid @enderror"
                            value="{{ old('vehicle_name', $vehicle->vehicle_name) }}">

                        @error('vehicle_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="row">

                        {{-- Warna --}}
                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">Warna</label>

                                <input
                                    type="text"
                                    name="color"
                                    class="form-control @error('color') is-invalid @enderror"
                                    value="{{ old('color', $vehicle->color) }}">

                            </div>

                        </div>

                        {{-- Jumlah Kursi --}}
                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">Jumlah Kursi</label>

                                <input
                                    type="number"
                                    name="seats"
                                    class="form-control @error('seats') is-invalid @enderror"
                                    value="{{ old('seats', $vehicle->seats) }}">

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        {{-- Transmisi --}}
                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">Transmisi</label>

                                <select
                                    name="transmission"
                                    class="form-select">

                                    <option value="manual"
                                        {{ old('transmission', $vehicle->transmission) == 'manual' ? 'selected' : '' }}>
                                        Manual
                                    </option>

                                    <option value="automatic"
                                        {{ old('transmission', $vehicle->transmission) == 'automatic' ? 'selected' : '' }}>
                                        Automatic
                                    </option>

                                </select>

                            </div>

                        </div>

                        {{-- Fuel --}}
                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">Bahan Bakar</label>

                                <input
                                    type="text"
                                    name="fuel"
                                    class="form-control"
                                    value="{{ old('fuel', $vehicle->fuel) }}">

                            </div>

                        </div>

                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Harga Sewa / Hari
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="price"
                                class="form-control"
                                value="{{ old('price', $vehicle->price) }}">

                        </div>

                    </div>

                    {{-- Status --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Status Kendaraan
                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option value="available"
                                {{ old('status', $vehicle->status) == 'available' ? 'selected' : '' }}>
                                Available
                            </option>

                            <option value="rented"
                                {{ old('status', $vehicle->status) == 'rented' ? 'selected' : '' }}>
                                Rented
                            </option>

                        </select>

                    </div>

                    {{-- Foto --}}
                    <div class="mb-4">

                        <label class="form-label">
                            Foto Kendaraan
                        </label>

                        <input
                            type="file"
                            id="vehicle_photo"
                            name="vehicle_photo"
                            class="form-control"
                            accept="image/*">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>

                        <div class="mt-3">

                            <img
                                id="preview"
                                src="{{ asset('uploads/vehicles/'.$vehicle->vehicle_photo) }}"
                                class="img-thumbnail"
                                width="220">

                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.vehicle.index') }}"
                            class="btn btn-secondary">

                            Kembali

                        </a>

                        <button
                            type="submit"
                            class="btn btn-warning text-white">

                            <i class="bi bi-pencil-square"></i>

                            Update

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
    document.getElementById('vehicle_photo').addEventListener('change', function(e) {

        const file = e.target.files[0];

        if (file) {

            document.getElementById('preview').src = URL.createObjectURL(file);

        }

    });
</script>

@endsection