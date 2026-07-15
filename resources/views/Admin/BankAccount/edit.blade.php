@extends('layouts.admin')

@section('title','Edit Bank Account')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-7">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h4 class="fw-bold">

                    Edit Bank Account

                </h4>

            </div>

            <div class="card-body">

                <form action="{{ route('admin.bankaccount.update',$bank_account->id) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label>Nama Bank</label>

                        <input
                            type="text"
                            name="bank_name"
                            class="form-control"
                            value="{{ old('bank_name',$bank_account->bank_name) }}">

                    </div>

                    <div class="mb-3">

                        <label>No Rekening</label>

                        <input
                            type="text"
                            name="account_number"
                            class="form-control"
                            value="{{ old('account_number',$bank_account->account_number) }}">

                    </div>

                    <div class="mb-3">

                        <label>Nama Pemilik</label>

                        <input
                            type="text"
                            name="account_holder_name"
                            class="form-control"
                            value="{{ old('account_holder_name',$bank_account->account_holder_name) }}">

                    </div>

                    <div class="mb-4">

                        <label>Status</label>

                        <select
                            name="is_active"
                            class="form-select">

                            <option value="1"
                                {{ $bank_account->is_active ? 'selected':'' }}>

                                Aktif

                            </option>

                            <option value="0"
                                {{ !$bank_account->is_active ? 'selected':'' }}>

                                Tidak Aktif

                            </option>

                        </select>

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('admin.bankaccount.index') }}"
                            class="btn btn-secondary">

                            Kembali

                        </a>

                        <button class="btn btn-warning text-white">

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