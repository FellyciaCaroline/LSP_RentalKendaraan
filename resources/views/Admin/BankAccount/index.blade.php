@extends('layouts.admin')

@section('title','Kelola Bank Account')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">

        <div>

            <h4 class="fw-bold mb-0">
                Kelola Bank Account
            </h4>

            <small class="text-muted">
                Daftar rekening yang dapat digunakan pelanggan untuk melakukan pembayaran.
            </small>

        </div>

        <a href="{{ route('admin.bankaccount.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Tambah Rekening

        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>No</th>
                        <th>Bank</th>
                        <th>No Rekening</th>
                        <th>Nama Pemilik</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($bank_accounts as $bank)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $bank->bank_name }}</td>

                    <td>{{ $bank->account_number }}</td>

                    <td>{{ $bank->account_holder_name }}</td>

                    <td>

                        @if($bank->is_active)

                            <span class="badge bg-success">
                                Aktif
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Tidak Aktif
                            </span>

                        @endif

                    </td>

                    <td class="text-center">

                        <a href="{{ route('admin.bankaccount.edit',$bank->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>

                            Edit

                        </a>

                        <form action="{{ route('admin.bankaccount.destroy',$bank->id) }}"
                            method="POST"
                            class="d-inline delete-form">

                            @csrf
                            @method('DELETE')

                            <button type="button"
                                class="btn btn-danger btn-sm btn-delete">

                                <i class="bi bi-trash"></i>

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center py-4 text-muted">

                        <i class="bi bi-bank fs-1 d-block mb-2"></i>

                        Belum ada rekening.

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@push('scripts')

<script>
    document.addEventListener("DOMContentLoaded", function() {

        document.querySelectorAll(".btn-delete").forEach(button => {

            button.addEventListener("click", function() {

                let form = this.closest(".delete-form");

                Swal.fire({

                    title: 'Hapus Pengumuman?',

                    text: 'Data yang dihapus tidak dapat dikembalikan.',

                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonColor: '#dc3545',

                    cancelButtonColor: '#6c757d',

                    confirmButtonText: 'Ya, Hapus!',

                    cancelButtonText: 'Batal'

                }).then((result) => {

                    if (result.isConfirmed) {

                        form.submit();

                    }

                });

            });

        });

    });
</script>

@endpush

@endsection