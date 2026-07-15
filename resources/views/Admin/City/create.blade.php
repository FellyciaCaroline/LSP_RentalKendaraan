@extends('layouts.admin')

@section('title', 'Tambah Kota')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-6">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">
                <h4 class="fw-bold mb-0">
                    Tambah Kota
                </h4>
                <small class="text-muted">
                    Tambahkan kota baru yang dapat digunakan pada sistem.
                </small>
            </div>

            <div class="card-body">

                <form action="{{ route('admin.city.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Kota
                        </label>

                        <input
                            type="text"
                            name="city_name"
                            class="form-control @error('city_name') is-invalid @enderror"
                            value="{{ old('city_name') }}"
                            placeholder="Contoh : Palembang">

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

                        <button class="btn btn-primary">

                            <i class="bi bi-save"></i>

                            Simpan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection