<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'app_name',
        'app_logo',
        'app_description',
        'country',
        'currency',
        'currency_symbol',
        'commission_rate',
        'support_email',
        'support_phone',
        'theme_color',
        'maintenance_mode',
    ];

    protected $casts = [
        'commission_rate' => 'float',
        'maintenance_mode' => 'boolean',
    ];

    public $timestamps = false;

    /**
     * Get setting by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set setting value
     */
    public static function setValue($key, $value)
    {
        return self::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
