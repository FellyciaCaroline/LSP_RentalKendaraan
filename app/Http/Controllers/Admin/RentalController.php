<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with([
            'renter.user',
            'vehicle.city'
        ])
            ->latest()
            ->get();

        return view('Admin.Rental.index', compact('rentals'));
    }

    public function show($id)
    {
        $rental = Rental::with([
            'renter.user',
            'vehicle.city'
        ])->findOrFail($id);

        return view('Admin.Rental.show', compact('rental'));
    }

    public function approve($id)
    {
        $rental = Rental::findOrFail($id);

        $rental->update([
            'status' => 'approved'
        ]);

        return redirect()
            ->route('admin.rental.index')
            ->with('success', 'Pemesanan berhasil disetujui.');
    }

    public function reject($id)
    {
        $rental = Rental::findOrFail($id);

        $rental->update([
            'status' => 'rejected'
        ]);

        return redirect()
            ->route('admin.rental.index')
            ->with('success', 'Pemesanan berhasil ditolak.');
    }
}
