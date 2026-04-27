<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ride;
use App\Models\Payment;
use App\Models\Driver;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_drivers' => Driver::count(),
            'total_rides' => Ride::count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'today_rides' => Ride::whereDate('created_at', today())->count(),
            'today_revenue' => Payment::whereDate('created_at', today())->where('status', 'completed')->sum('amount'),
            'active_drivers' => Driver::where('is_online', true)->count(),
            'pending_complaints' => Complaint::where('status', 'pending')->count(),
        ];

        $recent_rides = Ride::with(['customer', 'driver'])->latest()->take(5)->get();
        $recent_payments = Payment::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_rides', 'recent_payments'));
    }
}
