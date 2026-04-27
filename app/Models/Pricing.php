<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    protected $fillable = [
        'vehicle_type',
        'base_fare',
        'per_km_rate',
        'per_minute_rate',
    ];

    public function rides()
    {
        return $this->hasMany(Ride::class);
    }
}
