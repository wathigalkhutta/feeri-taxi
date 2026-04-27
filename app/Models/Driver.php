<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'license_number',
        'license_expiry',
        'vehicle_type_id',
        'vehicle_number',
        'vehicle_color',
        'vehicle_registration',
        'vehicle_insurance',
        'status',
        'is_verified',
        'is_blocked',
        'total_rides',
        'average_rating',
        'total_earnings',
        'bank_account',
        'bank_name',
        'account_holder_name',
        'documents_verified',
        'background_check_status',
    ];

    protected $casts = [
        'license_expiry' => 'date',
        'is_verified' => 'boolean',
        'is_blocked' => 'boolean',
        'documents_verified' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicleType()
    {
        return $this->belongsTo(CarType::class, 'vehicle_type_id');
    }

    public function rides()
    {
        return $this->hasMany(Ride::class, 'driver_id');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class, 'driver_id');
    }

    public function earnings()
    {
        return $this->hasMany(DriverEarning::class, 'driver_id');
    }

    public function documents()
    {
        return $this->hasMany(DriverDocument::class, 'driver_id');
    }
}
