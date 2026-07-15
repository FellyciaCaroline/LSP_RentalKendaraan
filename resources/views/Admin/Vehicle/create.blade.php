@extends('layouts.admin')

@section('title', 'Tambah Kendaraan')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h4 class="fw-bold mb-0">
                    Tambah Kendaraan
                </h4>

                <small class="text-muted">
                    Tambahkan kendaraan baru yang dapat disewakan.
                </small>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.vehicle.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    {{-- Kota --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Kota
                        </label>

                        <select
                            name="city_id"
                            class="form-select @error('city_id') is-invalid @enderror">

                            <option value="">
                                -- Pilih Kota --
                            </option>

                            @foreach($cities as $city)

                            <option value="{{ $city->id }}"
                                {{ old('city_id') == $city->id ? 'selected' : '' }}>

                                {{ $city->city_name }}

                            </option>

                            @endforeach

                        </select>

                        @error('city_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    {{-- Jenis Kendaraan --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Jenis Kendaraan
                        </label>

                        <select
                            name="vehicle_type"
                            class="form-select @error('vehicle_type') is-invalid @enderror">

                            <option value="">
                                -- Pilih Jenis --
                            </option>

                            <option value="car"
                                {{ old('vehicle_type') == 'car' ? 'selected' : '' }}>

                                Mobil

                            </option>

                            <option value="motorcycle"
                                {{ old('vehicle_type') == 'motorcycle' ? 'selected' : '' }}>

                                Motor

                            </option>

                        </select>

                        @error('vehicle_type')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    {{-- Nama --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Kendaraan
                        </label>

                        <input
                            type="text"
                            name="vehicle_name"
                            value="{{ old('vehicle_name') }}"
                            class="form-control @error('vehicle_name') is-invalid @enderror">

                        @error('vehicle_name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    <div class="row">

                        {{-- Warna --}}
                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">
                                    Warna
                                </label>

                                <input
                                    type="text"
                                    name="color"
                                    value="{{ old('color') }}"
                                    class="form-control @error('color') is-invalid @enderror">

                                @error('color')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                        </div>

                        {{-- Kursi --}}
                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">
                                    Jumlah Kursi
                                </label>

                                <input
                                    type="number"
                                    name="seats"
                                    value="{{ old('seats') }}"
                                    class="form-control @error('seats') is-invalid @enderror">

                                @error('seats')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        {{-- Transmisi --}}
                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">
                                    Transmisi
                                </label>

                                <select
                                    name="transmission"
                                    class="form-select @error('transmission') is-invalid @enderror">

                                    <option value="">
                                        -- Pilih --
                                    </option>

                                    <option value="manual"
                                        {{ old('transmission') == 'manual' ? 'selected' : '' }}>

                                        Manual

                                    </option>

                                    <option value="automatic"
                                        {{ old('transmission') == 'automatic' ? 'selected' : '' }}>

                                        Automatic

                                    </option>

                                </select>

                                @error('transmission')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                        </div>

                        {{-- Fuel --}}
                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label">
                                    Bahan Bakar
                                </label>

                                <input
                                    type="text"
                                    name="fuel"
                                    value="{{ old('fuel') }}"
                                    class="form-control @error('fuel') is-invalid @enderror">

                                @error('fuel')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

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
                                value="{{ old('price') }}"
                                class="form-control @error('price') is-invalid @enderror">

                        </div>

                        @error('price')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                        @enderror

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
                            class="form-control @error('vehicle_photo') is-invalid @enderror"
                            accept="image/*">

                        @error('vehicle_photo')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                        <div class="mt-3">

                            <img
                                id="preview"
                                src=""
                                class="img-thumbnail d-none"
                                width="220">

                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.vehicle.index') }}"
                            class="btn btn-secondary">

                            Kembali

                        </a>

                        <button type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-save"></i>

                            Simpan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
    document.getElementById('vehicle_photo').addEventListener('change', function(e) {

        const preview = document.getElementById('preview');

        const file = e.target.files[0];

        if (file) {

            preview.src = URL.createObjectURL(file);

            preview.classList.remove('d-none');

        }

    });
</script>

@endsection