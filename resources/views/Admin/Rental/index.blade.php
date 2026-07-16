@extends('layouts.admin')

@section('title','Pemesanan')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-white">

        <h4 class="fw-bold mb-0">
            Daftar Pemesanan
        </h4>

        <small class="text-muted">
            Kelola seluruh pemesanan kendaraan.
        </small>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>No</th>
                        <th>Penyewa</th>
                        <th>Kendaraan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($rentals as $rental)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            <strong>

                                {{ $rental->renter->full_name }}

                            </strong>

                            <br>

                            <small>

                                {{ $rental->renter->user->email }}

                            </small>

                        </td>

                        <td>

                            {{ $rental->vehicle->vehicle_name }}

                            <br>

                            <small>

                                {{ $rental->vehicle->city->city_name }}

                            </small>

                        </td>

                        <td>

                            {{ $rental->start_date }}

                            <br>

                            s/d

                            {{ $rental->end_date }}

                        </td>

                        <td>

                            Rp {{ number_format($rental->total_price,0,',','.') }}

                        </td>

                        <td>

                            @if($rental->status=='pending')

                            <span class="badge bg-warning">
                                Pending
                            </span>

                            @elseif($rental->status=='approved')

                            <span class="badge bg-primary">
                                Approved
                            </span>

                            @elseif($rental->status=='rejected')

                            <span class="badge bg-danger">
                                Rejected
                            </span>

                            @elseif($rental->status=='ongoing')

                            <span class="badge bg-success">
                                Ongoing
                            </span>

                            @else

                            <span class="badge bg-secondary">
                                Finished
                            </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('admin.rental.show',$rental->id) }}"
                                class="btn btn-primary btn-sm">

                                <i class="bi bi-eye"></i>

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center py-5">

                            Belum ada data.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection