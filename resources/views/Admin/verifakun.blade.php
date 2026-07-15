@extends('layouts.admin')

@section('title', 'Verifikasi Akun')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-bold">Verifikasi Akun Renter</h4>
            <small class="text-muted">
                Daftar akun renter yang menunggu verifikasi.
            </small>
        </div>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($renters as $renter)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $renter->full_name }}</td>

                        <td>{{ $renter->user->email }}</td>

                        <td>{{ $renter->phone }}</td>

                        <td>

                            @if($renter->verification_status == 'pending')

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            @elseif($renter->verification_status == 'approved')

                                <span class="badge bg-success">
                                    Approved
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Rejected
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('admin.renter.show', $renter->id) }}"
                               class="btn btn-primary btn-sm">

                                <i class="bi bi-eye-fill"></i>
                                Detail

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data renter.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection