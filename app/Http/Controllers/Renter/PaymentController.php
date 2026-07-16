<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with([
            'rental.vehicle',
            'bankAccount'
        ])
            ->whereHas('rental', function ($q) {
                $q->where('renter_id', Auth::user()->renter->id);
            })
            ->get();

        return view('Renter.Payment.index', compact('payments'));
    }

    public function create($rentalId)
    {
        $rental = Rental::with('vehicle')
            ->findOrFail($rentalId);

        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view(
            'Renter.Payment.create',
            compact('rental', 'bankAccounts')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'sender_name' => 'required|string|max:255',
            'payment_date' => 'required|date',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $payment = Payment::where('rental_id', $request->rental_id)->first();

        if ($payment && $payment->status != 'rejected') {
            return back()->with('error', 'Pembayaran sudah dikirim.');
        }

        $image = time() . '.' . $request->proof_image->extension();

        $request->proof_image
            ->move(public_path('uploads/payments'), $image);

        $rental = Rental::findOrFail($request->rental_id);

        Payment::create([
            'rental_id' => $rental->id,
            'bank_account_id' => $request->bank_account_id,
            'amount' => $rental->total_price,
            'sender_name' => $request->sender_name,
            'payment_date' => $request->payment_date,
            'proof_image' => $image,
            'status' => 'pending'

        ]);

        return redirect()
            ->route('renter.payment.index')
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim.');
    }

    public function show($id)
    {
        $payment = Payment::with([
            'rental.vehicle',
            'bankAccount'
        ])->findOrFail($id);

        return view('Renter.Payment.show', compact('payment'));
    }
}
