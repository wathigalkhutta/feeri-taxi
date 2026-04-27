<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ride_id',
        'user_id',
        'driver_id',
        'amount',
        'payment_method',
        'transaction_id',
        'status',
        'commission_amount',
        'driver_earnings',
        'notes',
    ];

    protected $casts = [
        'amount' => 'float',
        'commission_amount' => 'float',
        'driver_earnings' => 'float',
    ];

    public function ride()
    {
        return $this->belongsTo(Ride::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function refund()
    {
        return $this->hasOne(Refund::class);
    }
}
