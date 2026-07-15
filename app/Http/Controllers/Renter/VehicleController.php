<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Vehicle::with('city')
            ->where('status', 'available');

        if ($request->city) {

            $query->where('city_id', $request->city);
        }

        if ($request->type) {

            $query->where('vehicle_type', $request->type);
        }

        $vehicles = $query->paginate(9);

        $cities = City::orderBy('city_name')->get();

        return view(
            'Renter.Vehicle.index',
            compact(
                'vehicles',
                'cities'
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vehicle = Vehicle::with('city')->findOrFail($id);

        return view(
            'Renter.Vehicle.show',
            compact('vehicle')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
