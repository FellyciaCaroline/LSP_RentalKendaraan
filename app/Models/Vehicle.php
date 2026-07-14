<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'city_id',
        'vehicle_type',
        'vehicle_name',
        'color',
        'transmission',
        'fuel',
        'seats',
        'price',
        'status',
        'vehicle_photo',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}