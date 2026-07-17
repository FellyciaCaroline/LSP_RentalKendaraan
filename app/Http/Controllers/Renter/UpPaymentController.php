<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpPaymentController extends Controller
{
    public function index()
    {
        $renter = Auth::user()->renter;
        $rentals = Rental::with('vehicle')
            ->where('renter_id', $renter->id)
            ->latest()
            ->get();

        return view('Renter.UpPayment.index', compact('rentals'));
    }
}
