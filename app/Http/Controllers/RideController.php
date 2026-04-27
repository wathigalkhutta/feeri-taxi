<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use Illuminate\Http\Request;

class RideController extends Controller
{
    public function index()
    {
        $rides = Ride::with(['customer', 'driver'])->paginate(15);
        $stats = [
            'total_rides' => Ride::count(),
            'completed_rides' => Ride::where('status', 'completed')->count(),
            'total_revenue' => Ride::where('status', 'completed')->sum('fare'),
        ];
        return view('admin.rides.index', compact('rides', 'stats'));
    }

    public function show(Ride $ride)
    {
        return view('admin.rides.show', compact('ride'));
    }

    public function track(Ride $ride)
    {
        return view('admin.rides.track', compact('ride'));
    }
}
