<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\BankAccount;
use App\Models\City;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Renter;
use App\Models\Vehicle;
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

        $totalCars = Vehicle::where('vehicle_type', 'car')->count();

        $totalMotorcycles = Vehicle::where('vehicle_type', 'motorcycle')->count();

        $totalVehicles = Vehicle::count();

        $totalCities = City::count();

        $totalBanks = BankAccount::count();

        $totalRenters = Renter::count();

        $latestAnnouncements = Announcement::latest()
            ->take(3)
            ->get();

        return view('Admin.home', compact(
            'pendingRenters',
            'pendingRentals',
            'pendingPayments',
            'totalAnnouncements',
            'totalRenters',
            'totalVehicles',
            'totalCars',
            'totalMotorcycles',
            'totalCities',
            'totalBanks',
            'latestAnnouncements'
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
