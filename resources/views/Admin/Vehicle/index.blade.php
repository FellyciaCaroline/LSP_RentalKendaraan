@extends('layouts.admin')

@section('title', 'Kelola Kendaraan')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-white d-flex justify-content-between align-items-center">

        <div>
            <h4 class="fw-bold mb-0">
                Kelola Kendaraan
            </h4>

            <small class="text-muted">
                Daftar kendaraan yang tersedia pada sistem rental.
            </small>
        </div>

        <a href="{{ route('admin.vehicle.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Kendaraan
        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="70">No</th>

                        <th width="90">
                            Foto
                        </th>

                        <th>Nama Kendaraan</th>

                        <th>Tipe</th>

                        <th>Kota</th>

                        <th>Harga / Hari</th>

                        <th>Status</th>

                        <th width="180" class="text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($vehicles as $vehicle)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <img src="{{ asset('uploads/vehicles/'.$vehicle->vehicle_photo) }}"
                                width="70"
                                height="55"
                                class="rounded border object-fit-cover">

                        </td>

                        <td>

                            <div class="fw-semibold">
                                {{ $vehicle->vehicle_name }}
                            </div>

                            <small class="text-muted">

                                {{ ucfirst($vehicle->color) }}
                                •

                                {{ ucfirst($vehicle->transmission) }}

                            </small>

                        </td>

                        <td>

                            @if($vehicle->vehicle_type == 'car')

                            <span class="badge bg-primary">
                                <i class="bi bi-car-front-fill"></i>
                                Car
                            </span>

                            @else

                            <span class="badge bg-success">
                                <i class="bi bi-bicycle"></i>
                                Motorcycle
                            </span>

                            @endif

                        </td>

                        <td>

                            {{ $vehicle->city->city_name }}

                        </td>

                        <td>

                            Rp {{ number_format($vehicle->price,0,',','.') }}

                        </td>

                        <td>

                            @if($vehicle->status=='available')

                            <span class="badge bg-success">

                                Available

                            </span>

                            @else

                            <span class="badge bg-danger">

                                Rented

                            </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a href="{{ route('admin.vehicle.edit',$vehicle->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                                Edit

                            </a>

                            <form action="{{ route('admin.vehicle.destroy',$vehicle->id) }}"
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

                        <td colspan="8"
                            class="text-center py-5 text-muted">

                            <i class="bi bi-car-front display-5 d-block mb-2"></i>

                            Belum ada data kendaraan.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- SweetAlert Delete --}}

@push('scripts')

<script>
    document.querySelectorAll('.btn-delete').forEach(button => {

        button.addEventListener('click', function() {

            let form = this.closest('.delete-form');

            Swal.fire({

                title: 'Hapus Kendaraan?',

                text: 'Data kendaraan akan dihapus secara permanen.',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Ya, Hapus',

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