<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicles = Vehicle::with('city')->get();

        return view(
            'Admin.Vehicle.index',
            compact('vehicles')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cities = City::orderBy('city_name')->get();

        return view(
            'Admin.Vehicle.create',
            compact('cities')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'vehicle_type' => 'required|in:motorcycle,car',
            'vehicle_name' => 'required|string|max:100',
            'color' => 'required|string|max:50',
            'transmission' => 'required|in:manual,automatic',
            'fuel' => 'required|string|max:50',
            'seats' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'vehicle_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'city_id.required' => 'Kota wajib dipilih.',
            'vehicle_type.required' => 'Jenis kendaraan wajib dipilih.',
            'vehicle_name.required' => 'Nama kendaraan wajib diisi.',
            'color.required' => 'Warna kendaraan wajib diisi.',
            'transmission.required' => 'Transmisi wajib dipilih.',
            'fuel.required' => 'Bahan bakar wajib diisi.',
            'seats.required' => 'Jumlah kursi wajib diisi.',
            'price.required' => 'Harga sewa wajib diisi.',
            'vehicle_photo.required' => 'Foto kendaraan wajib diupload.',
        ]);

        $photoName = time() . '_' . uniqid() . '.' . $request->vehicle_photo->extension();

        $request->vehicle_photo->move(
            public_path('uploads/vehicles'),
            $photoName
        );

        Vehicle::create([
            'city_id' => $request->city_id,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_name' => $request->vehicle_name,
            'color' => $request->color,
            'transmission' => $request->transmission,
            'fuel' => $request->fuel,
            'seats' => $request->seats,
            'price' => $request->price,
            'vehicle_photo' => $photoName,
            // status otomatis "available"
        ]);

        return redirect()
            ->route('admin.vehicle.index')
            ->with('success', 'Vehicle berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $cities = City::all();

        return view(
            'Admin.Vehicle.edit',
            compact(
                'vehicle',
                'cities'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'vehicle_type' => 'required|in:motorcycle,car',
            'vehicle_name' => 'required|string|max:100',
            'color' => 'required|string|max:50',
            'transmission' => 'required|in:manual,automatic',
            'fuel' => 'required|string|max:50',
            'seats' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented',
            'vehicle_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoName = $vehicle->vehicle_photo;

        if ($request->hasFile('vehicle_photo')) {

            $oldPhoto = public_path('uploads/vehicles/' . $vehicle->vehicle_photo);

            if (file_exists($oldPhoto)) {
                unlink($oldPhoto);
            }

            $photoName = time() . '_' . uniqid() . '.' . $request->vehicle_photo->extension();

            $request->vehicle_photo->move(
                public_path('uploads/vehicles'),
                $photoName
            );
        }

        $vehicle->update([
            'city_id' => $request->city_id,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_name' => $request->vehicle_name,
            'color' => $request->color,
            'transmission' => $request->transmission,
            'fuel' => $request->fuel,
            'seats' => $request->seats,
            'price' => $request->price,
            'status' => $request->status,
            'vehicle_photo' => $photoName,
        ]);

        return redirect()
            ->route('admin.vehicle.index')
            ->with('success', 'Data vehicle berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $photoPath = public_path('uploads/vehicles/' . $vehicle->vehicle_photo);

        if (file_exists($photoPath)) {
            unlink($photoPath);
        }

        $vehicle->delete();

        return redirect()
            ->route('admin.vehicle.index')
            ->with('success', 'Vehicle berhasil dihapus.');
    }
}
