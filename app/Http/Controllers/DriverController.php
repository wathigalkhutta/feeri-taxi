<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('user')->paginate(15);
        return view('admin.drivers.index', compact('drivers'));
    }

    public function show(Driver $driver)
    {
        return view('admin.drivers.show', compact('driver'));
    }

    public function verify(Driver $driver)
    {
        $driver->update([
            'is_verified' => true,
            'verification_date' => now(),
        ]);
        return redirect()->back()->with('success', 'تم التحقق من السائق');
    }

    public function reject(Driver $driver)
    {
        $driver->update(['is_verified' => false]);
        return redirect()->back()->with('success', 'تم رفض السائق');
    }
}
