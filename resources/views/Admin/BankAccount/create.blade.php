@extends('layouts.admin')

@section('title','Tambah Bank Account')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-7">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h4 class="fw-bold mb-0">

                    Tambah Bank Account

                </h4>

                <small class="text-muted">

                    Tambahkan rekening pembayaran.

                </small>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.bankaccount.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Bank

                        </label>

                        <input
                            type="text"
                            name="bank_name"
                            class="form-control @error('bank_name') is-invalid @enderror"
                            value="{{ old('bank_name') }}"
                            placeholder="Contoh : BCA">

                        @error('bank_name')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Nomor Rekening

                        </label>

                        <input
                            type="text"
                            name="account_number"
                            class="form-control"
                            value="{{ old('account_number') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Pemilik

                        </label>

                        <input
                            type="text"
                            name="account_holder_name"
                            class="form-control"
                            value="{{ old('account_holder_name') }}">

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.bankaccount.index') }}"
                            class="btn btn-secondary">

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