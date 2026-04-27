<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ride;
use App\Models\User;
use App\Models\Driver;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $totalRides = Ride::count();
        $totalUsers = User::count();
        $totalDrivers = Driver::count();
        $totalRevenue = Ride::sum('fare');
        
        $ridesThisMonth = Ride::whereMonth('created_at', Carbon::now()->month)->count();
        $revenueThisMonth = Ride::whereMonth('created_at', Carbon::now()->month)->sum('fare');
        
        return view('admin.reports.index', compact(
            'totalRides',
            'totalUsers',
            'totalDrivers',
            'totalRevenue',
            'ridesThisMonth',
            'revenueThisMonth'
        ));
    }

    public function generateRideReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        $rides = Ride::whereBetween('created_at', [$startDate, $endDate])->get();
        
        return view('admin.reports.ride_report', compact('rides', 'startDate', 'endDate'));
    }

    public function generateRevenueReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        $revenue = Ride::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(fare) as total')
            ->groupBy('date')
            ->get();
        
        return view('admin.reports.revenue_report', compact('revenue', 'startDate', 'endDate'));
    }
}
