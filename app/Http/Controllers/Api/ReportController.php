<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\User;
use App\Models\Driver;
use App\Models\Payment;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Get revenue report
     */
    public function getRevenueReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth());
        $endDate = $request->get('end_date', now());

        $totalRevenue = Payment::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->sum('amount');

        $dailyRevenue = Payment::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->get();

        return response()->json([
            'total_revenue' => $totalRevenue,
            'daily_revenue' => $dailyRevenue,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Get rides report
     */
    public function getRidesReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth());
        $endDate = $request->get('end_date', now());

        $totalRides = Ride::whereBetween('created_at', [$startDate, $endDate])->count();
        $completedRides = Ride::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->count();
        $cancelledRides = Ride::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'cancelled')
            ->count();

        return response()->json([
            'total_rides' => $totalRides,
            'completed_rides' => $completedRides,
            'cancelled_rides' => $cancelledRides,
            'completion_rate' => $totalRides > 0 ? ($completedRides / $totalRides) * 100 : 0,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Get users report
     */
    public function getUsersReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth());
        $endDate = $request->get('end_date', now());

        $totalUsers = User::whereBetween('created_at', [$startDate, $endDate])->count();
        $activeUsers = User::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_blocked', false)
            ->count();
        $blockedUsers = User::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_blocked', true)
            ->count();

        return response()->json([
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
            'blocked_users' => $blockedUsers,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Get drivers report
     */
    public function getDriversReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth());
        $endDate = $request->get('end_date', now());

        $totalDrivers = Driver::whereBetween('created_at', [$startDate, $endDate])->count();
        $activeDrivers = Driver::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'active')
            ->count();
        $suspendedDrivers = Driver::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'suspended')
            ->count();

        return response()->json([
            'total_drivers' => $totalDrivers,
            'active_drivers' => $activeDrivers,
            'suspended_drivers' => $suspendedDrivers,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Get complaints report
     */
    public function getComplaintsReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth());
        $endDate = $request->get('end_date', now());

        $totalComplaints = Complaint::whereBetween('created_at', [$startDate, $endDate])->count();
        $resolvedComplaints = Complaint::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'resolved')
            ->count();
        $openComplaints = Complaint::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'open')
            ->count();

        return response()->json([
            'total_complaints' => $totalComplaints,
            'resolved_complaints' => $resolvedComplaints,
            'open_complaints' => $openComplaints,
            'resolution_rate' => $totalComplaints > 0 ? ($resolvedComplaints / $totalComplaints) * 100 : 0,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Export report
     */
    public function exportReport(Request $request)
    {
        $reportType = $request->get('type', 'revenue');
        $format = $request->get('format', 'csv');

        // Generate report based on type
        $report = match($reportType) {
            'revenue' => $this->getRevenueReport($request),
            'rides' => $this->getRidesReport($request),
            'users' => $this->getUsersReport($request),
            'drivers' => $this->getDriversReport($request),
            'complaints' => $this->getComplaintsReport($request),
            default => null,
        };

        if (!$report) {
            return response()->json(['message' => 'Invalid report type'], 400);
        }

        return response()->json([
            'message' => 'Report exported successfully',
            'report' => $report->getData(),
            'format' => $format,
        ]);
    }
}
