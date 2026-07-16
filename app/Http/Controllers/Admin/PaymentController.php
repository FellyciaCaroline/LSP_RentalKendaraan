<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with([
            'rental.renter.user',
            'rental.vehicle.city',
            'bankAccount'
        ])
            ->get();

        return view('Admin.Payment.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with([
            'rental.renter.user',
            'rental.vehicle.city',
            'bankAccount'
        ])->findOrFail($id);

        return view('Admin.Payment.show', compact('payment'));
    }

    public function approve($id)
    {
        $payment = Payment::findOrFail($id);

        $payment->update([
            'status' => 'approved'
        ]);

        $payment->rental->update([
            'status' => 'ongoing'
        ]);

        return redirect()
            ->route('admin.payment.index')
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject($id)
    {
        $payment = Payment::findOrFail($id);

        $payment->update([
            'status' => 'rejected'
        ]);

        $payment->rental->update([
            'status' => 'approved'
        ]);

        return redirect()
            ->route('admin.payment.index')
            ->with('success', 'Pembayaran ditolak.');
    }
}
