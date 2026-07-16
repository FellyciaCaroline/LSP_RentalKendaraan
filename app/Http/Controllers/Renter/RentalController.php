<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $renter = Auth::user()->renter;
        $rentals = Rental::with('vehicle')
            ->where('renter_id', $renter->id)
            ->latest()
            ->get();

        return view('Renter.Rental.index', compact('rentals'));
    }

    public function create($vehicleId)
    {
        $vehicle = Vehicle::with('city')->findOrFail($vehicleId);

        return view('Renter.Rental.create', compact('vehicle'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        $renterId = Auth::user()->renter->id;

        $hasRental = Rental::where('renter_id', $renterId)
            ->where('vehicle_id', $request->vehicle_id)
            ->whereIn('status', [
                'pending',
                'approved',
                'ongoing'
            ])
            ->exists();

        if ($hasRental) {
            return back()->with('error', 'Anda masih memiliki penyewaan yang sedang diproses untuk kendaraan ini.');
        }

        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        $totalDays = Carbon::parse($request->start_date)
            ->diffInDays(Carbon::parse($request->end_date));

        $renter = Auth::user()->renter;

        Rental::create([
            'renter_id' => $renter->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $totalDays,
            'total_price' => $totalDays * $vehicle->price,
            'status' => 'pending'
        ]);

        return redirect()
            ->route('renter.rental.index')
            ->with('success', 'Pemesanan berhasil dibuat.');
    }

    public function show($id)
    {
        $renter = Auth::user()->renter;
        $rental = Rental::with(['vehicle.city'])
            ->where('renter_id', $renter->id)
            ->findOrFail($id);

        return view('Renter.Rental.show', compact('rental'));
    }
}
