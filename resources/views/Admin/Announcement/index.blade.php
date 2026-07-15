@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">

        <div>
            <h4 class="fw-bold mb-0">Kelola Pengumuman</h4>
            <small class="text-muted">
                Daftar seluruh pengumuman yang ditampilkan kepada pengguna.
            </small>
        </div>

        <a href="{{ route('admin.announcement.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Pengumuman
        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th width="60">No</th>
                        <th>Judul</th>
                        <th>Isi Pengumuman</th>
                        <th width="140">Tanggal</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($announcements as $announcement)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $announcement->title }}
                        </td>

                        <td>

                            {{ $announcement->content }}

                        </td>

                        <td>

                            {{ $announcement->created_at->format('d M Y') }}

                        </td>

                        <td class="text-center">

                            <a href="{{ route('admin.announcement.edit',$announcement->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>
                                Edit

                            </a>

                            <form action="{{ route('admin.announcement.destroy',$announcement->id) }}"
                                method="POST"
                                class="d-inline delete-form">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm btn-delete">

                                    <i class="bi bi-trash"></i>

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center py-5 text-muted">

                            <i class="bi bi-megaphone fs-1 d-block mb-2"></i>

                            Belum ada pengumuman.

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