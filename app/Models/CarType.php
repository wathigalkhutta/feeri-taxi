<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'base_fare',
        'per_km_rate',
        'per_minute_rate',
        'capacity',
        'is_active',
    ];

    protected $casts = [
        'base_fare' => 'float',
        'per_km_rate' => 'float',
        'per_minute_rate' => 'float',
        'is_active' => 'boolean',
    ];

    public function drivers()
    {
        return $this->hasMany(Driver::class, 'vehicle_type_id');
    }

    public function rides()
    {
        return $this->hasMany(Ride::class, 'vehicle_type_id');
    }
}
