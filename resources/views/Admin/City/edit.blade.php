@extends('layouts.admin')

@section('title', 'Edit Kota')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-6">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">
                <h4 class="fw-bold mb-0">
                    Edit Kota
                </h4>
                <small class="text-muted">
                    Ubah informasi kota.
                </small>
            </div>

            <div class="card-body">

                <form action="{{ route('admin.city.update', $city->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Kota
                        </label>

                        <input
                            type="text"
                            name="city_name"
                            class="form-control @error('city_name') is-invalid @enderror"
                            value="{{ old('city_name', $city->city_name) }}"
                            placeholder="Masukkan nama kota">

                        @error('city_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.city.index') }}"
                           class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>
                            Kembali

                        </a>

                        <button type="submit"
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

@endsection