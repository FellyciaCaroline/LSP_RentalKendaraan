<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'rental_id',
        'bank_account_id',
        'amount',
        'sender_name',
        'payment_date',
        'proof_image',
        'status',
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }
}