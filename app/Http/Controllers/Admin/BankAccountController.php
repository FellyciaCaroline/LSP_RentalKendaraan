<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bank_accounts = BankAccount::all();
        return view('Admin.BankAccount.index', compact('bank_accounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.bankaccount.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string',
            'account_number' => 'required|string|unique:bank_accounts,account_number',
            'account_holder_name' => 'required|string',
        ], [
            'bank_name.required' => 'Bank Name wajib diisi.',
            'account_number.required' => 'Account Number wajib diisi.',
            'account_holder_name.required' => 'Account Holder Name wajib diisi.',
        ]);

        BankAccount::create([
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder_name' => $request->account_holder_name,
        ]);

        return redirect()
            ->route('admin.bankaccount.index')
            ->with('success', 'Bank Account berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BankAccount $bankAccount)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $bank_account = BankAccount::findOrFail($id);
        return view('Admin.BankAccount.edit', compact('bank_account'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $bank_account = BankAccount::findOrFail($id);

        $request->validate([
            'bank_name' => 'required|string',
            'account_number' => 'required|string|',
            'account_holder_name' => 'required|string',
            'is_active' => 'required|boolean',
        ], [
            'bank_name.required' => 'Bank Name wajib diisi.',
            'account_number.required' => 'Account Number wajib diisi.',
            'account_holder_name.required' => 'Account Holder Name wajib diisi.',
            'is_active.required' => 'Status wajib diisi.',
        ]);

        $bank_account->update([
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder_name' => $request->account_holder_name,
            'is_active' => $request->is_active
        ]);

        return redirect()
            ->route('admin.bankaccount.index')
            ->with('success', 'Data bank account berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $bank_account = BankAccount::findOrFail($id);

        $bank_account->delete();

        return redirect()
            ->route('admin.bankaccount.index')
            ->with('success', 'Bank Account berhasil dihapus.');
    }
}
