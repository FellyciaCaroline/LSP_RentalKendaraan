@extends('layouts.admin')

@section('title', 'Kelola Kota')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">

        <div>
            <h4 class="fw-bold mb-0">Kelola Kota</h4>
            <small class="text-muted">
                Daftar kota yang tersedia pada sistem rental kendaraan.
            </small>
        </div>

        <a href="{{ route('admin.city.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Kota
        </a>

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
                        <th width="70">No</th>
                        <th>Nama Kota</th>
                        <th>Dibuat</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($cities as $city)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $city->city_name }}
                        </td>

                        <td>
                            {{ $city->created_at->format('d M Y') }}
                        </td>

                        <td class="text-center">

                            <a href="{{ route('admin.city.edit', $city->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>
                                Edit

                            </a>

                            <form action="{{ route('admin.city.destroy',$city->id) }}"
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
                        <td colspan="4" class="text-center text-muted py-4">

                            <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>

                            Belum ada data kota.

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
    document.querySelectorAll('.btn-delete').forEach(button => {

        button.addEventListener('click', function() {

            let form = this.closest('.delete-form');

            Swal.fire({

                title: 'Hapus Data?',

                text: "Data yang dihapus tidak dapat dikembalikan.",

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
</script>

@endpush

@endsection