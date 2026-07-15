<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cities = City::all();
        return view('Admin.City.index', compact('cities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.city.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'city_name' => 'required|string|max:100|unique:cities,city_name',
        ], [
            'city_name.required' => 'Nama kota wajib diisi.',
            'city_name.unique' => 'Kota sudah ada.',
        ]);

        City::create([
            'city_name' => $request->city_name,
        ]);

        return redirect()
            ->route('admin.city.index')
            ->with('success', 'Kota berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $city = City::findOrFail($id);
        return view('Admin.City.edit', compact('city'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $city = City::findOrFail($id);

        $request->validate([
            'city_name' => 'required|max:100|unique:cities,city_name,'
        ], [
            'city_name.required' => 'Nama kota wajib diisi.',
            'city_name.unique' => 'Nama kota sudah ada.',
        ]);

        $cityName = ucwords(strtolower(trim($request->city_name)));

        $city->update([
            'city_name' => $cityName,
        ]);

        return redirect()
            ->route('admin.city.index')
            ->with('success', 'Data kota berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $city = City::findOrFail($id);

        $city->delete();

        return redirect()
            ->route('admin.city.index')
            ->with('success', 'Kota berhasil dihapus.');
    }
}
