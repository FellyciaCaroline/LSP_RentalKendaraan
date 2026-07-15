<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Renter;

class RenterController extends Controller
{
    public function index()
    {
        $renters = Renter::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.verifakun', compact('renters'));
    }

    public function show($id)
    {
        $renter = Renter::with('user')->findOrFail($id);

        return view('Admin.detailakun', compact('renter'));
    }

    public function approve($id)
    {
        $renter = Renter::findOrFail($id);

        $renter->verification_status = 'approved';
        $renter->save();

        return redirect()->route('admin.renter.index')
            ->with('success', 'Akun berhasil disetujui.');
    }

    public function reject($id)
    {
        $renter = Renter::findOrFail($id);

        $renter->verification_status = 'rejected';
        $renter->save();

        return redirect()->route('admin.renter.index')
            ->with('success', 'Akun berhasil ditolak.');
    }
}
