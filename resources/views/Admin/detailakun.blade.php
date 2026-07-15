@extends('layouts.admin')

@section('title', 'Detail Akun Renter')

@section('content')

<div class="row">

    <div class="col-lg-8">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">
                <h4 class="mb-0 fw-bold">
                    Detail Akun Renter
                </h4>
            </div>

            <div class="card-body">

                <table class="table table-borderless">

                    <tr>
                        <th width="220">Nama Lengkap</th>
                        <td>{{ $renter->full_name }}</td>
                    </tr>

                    <tr>
                        <th>Username</th>
                        <td>{{ $renter->user->username }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $renter->user->email }}</td>
                    </tr>

                    <tr>
                        <th>NIK</th>
                        <td>{{ $renter->nik }}</td>
                    </tr>

                    <tr>
                        <th>No. Handphone</th>
                        <td>{{ $renter->phone }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $renter->address }}</td>
                    </tr>

                    <tr>
                        <th>Status Verifikasi</th>
                        <td>

                            @if($renter->verification_status == 'pending')

                            <span class="badge bg-warning text-dark fs-6">
                                Pending
                            </span>

                            @elseif($renter->verification_status == 'approved')

                            <span class="badge bg-success fs-6">
                                Approved
                            </span>

                            @else

                            <span class="badge bg-danger fs-6">
                                Rejected
                            </span>

                            @endif

                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>



    <div class="col-lg-4">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">
                <h5 class="mb-0">
                    Foto KTP
                </h5>
            </div>

            <div class="card-body text-center">

                <img
                    src="{{ asset('uploads/ktp/' . $renter->ktp_photo) }}"
                    class="img-fluid rounded border"
                    style="max-height:350px;"
                    alt="Foto KTP">

            </div>

        </div>

    </div>

</div>


@if($renter->verification_status == 'pending')

<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">
            Aksi Verifikasi
        </h5>

    </div>

    <div class="card-body d-flex gap-3">

        <form action="{{ route('admin.renter.approve', $renter->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <button
                type="submit"
                class="btn btn-success">

                <i class="bi bi-check-circle-fill"></i>

                Approve

            </button>

        </form>


        <form action="{{ route('admin.renter.reject', $renter->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <button
                type="submit"
                class="btn btn-danger">

                <i class="bi bi-x-circle-fill"></i>

                Reject

            </button>

        </form>


        <a href="{{ route('admin.renter.index') }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

</div>

@else

<div class="card shadow-sm border-0 mt-4">

    <div class="card-body">

        <div class="alert alert-info mb-0">

            Akun ini telah diverifikasi.

        </div>

        <a href="{{ route('admin.renter.index') }}"
            class="btn btn-secondary mt-3">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

</div>

@endif

@endsection