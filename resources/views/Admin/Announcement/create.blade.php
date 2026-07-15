@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">
                <h4 class="fw-bold mb-0">
                    Tambah Pengumuman
                </h4>
                <small class="text-muted">
                    Tambahkan pengumuman baru yang akan ditampilkan kepada pengguna.
                </small>
            </div>

            <div class="card-body">

                <form action="{{ route('admin.announcement.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Judul Pengumuman
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}"
                            placeholder="Masukkan judul pengumuman">

                        @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Isi Pengumuman
                        </label>

                        <textarea
                            name="content"
                            rows="6"
                            class="form-control @error('content') is-invalid @enderror"
                            placeholder="Masukkan isi pengumuman">{{ old('content') }}</textarea>

                        @error('content')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.announcement.index') }}"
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