<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SharedRide extends Model
{
    use HasFactory;

    protected $fillable = [
        'ride_id',
        'passenger_user_id',
        'share_percentage',
        'amount_paid',
    ];

    protected $casts = [
        'share_percentage' => 'float',
        'amount_paid' => 'float',
    ];

    public function ride()
    {
        return $this->belongsTo(Ride::class);
    }

    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_user_id');
    }
}
