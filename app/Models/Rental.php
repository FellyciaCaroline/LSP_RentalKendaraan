<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'renter_id',
        'vehicle_id',
        'start_date',
        'end_date',
        'total_days',
        'total_price',
        'status',
    ];

    public function renter()
    {
        return $this->belongsTo(Renter::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}