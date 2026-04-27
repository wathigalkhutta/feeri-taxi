<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverEarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'ride_id',
        'gross_amount',
        'commission_amount',
        'net_amount',
        'date',
    ];

    protected $casts = [
        'gross_amount' => 'float',
        'commission_amount' => 'float',
        'net_amount' => 'float',
        'date' => 'date',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function ride()
    {
        return $this->belongsTo(Ride::class);
    }
}
