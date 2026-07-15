<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Renter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function adminhome()
    {
        $pendingRenters = Renter::where('verification_status', 'pending')->count();

        $pendingRentals = Rental::where('status', 'pending')->count();

        $pendingPayments = Payment::where('status', 'pending')->count();

        $totalAnnouncements = Announcement::count();

        return view('Admin.home', compact(
            'pendingRenters',
            'pendingRentals',
            'pendingPayments',
            'totalAnnouncements'
        ));
    }

    public function renterhome()
    {
        $renter = Auth::user()->renter;

        $announcements = Announcement::latest()
            ->take(3)
            ->get();

        return view('Renter.home', compact(
            'renter',
            'announcements'
        ));
    }
}
