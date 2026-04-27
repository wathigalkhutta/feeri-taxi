<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RideController extends Controller
{
    /**
     * Get all rides
     */
    public function index(Request $request)
    {
        $query = Ride::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $rides = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $rides->items(),
            'pagination' => [
                'total' => $rides->total(),
                'per_page' => $rides->perPage(),
                'current_page' => $rides->currentPage(),
            ],
        ]);
    }

    /**
     * Get a specific ride
     */
    public function show(Ride $ride)
    {
        return response()->json([
            'ride' => $ride->load(['user', 'driver', 'payment']),
        ]);
    }

    /**
     * Cancel a ride
     */
    public function cancelRide(Ride $ride)
    {
        if ($ride->status !== 'pending' && $ride->status !== 'accepted') {
            return response()->json(['message' => 'Cannot cancel this ride'], 400);
        }

        $ride->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Ride cancelled successfully',
            'ride' => $ride,
        ]);
    }

    /**
     * Complete a ride
     */
    public function completeRide(Ride $ride)
    {
        if ($ride->status !== 'in_progress') {
            return response()->json(['message' => 'Cannot complete this ride'], 400);
        }

        $ride->update(['status' => 'completed', 'completed_at' => now()]);

        return response()->json([
            'message' => 'Ride completed successfully',
            'ride' => $ride,
        ]);
    }

    /**
     * Track a ride
     */
    public function trackRide(Ride $ride)
    {
        return response()->json([
            'ride' => $ride,
            'tracking' => [
                'driver_location' => [
                    'latitude' => 25.2048,
                    'longitude' => 55.2708,
                ],
                'user_location' => [
                    'latitude' => 25.1972,
                    'longitude' => 55.2744,
                ],
                'estimated_arrival' => '5 minutes',
            ],
        ]);
    }

    /**
     * Get daily statistics
     */
    public function getDailyStats()
    {
        $today = now()->toDateString();

        return response()->json([
            'date' => $today,
            'total_rides' => Ride::whereDate('created_at', $today)->count(),
            'completed_rides' => Ride::whereDate('created_at', $today)->where('status', 'completed')->count(),
            'cancelled_rides' => Ride::whereDate('created_at', $today)->where('status', 'cancelled')->count(),
            'total_revenue' => Ride::whereDate('created_at', $today)->sum('fare'),
        ]);
    }

    /**
     * Get weekly statistics
     */
    public function getWeeklyStats()
    {
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        return response()->json([
            'week' => $startOfWeek->format('Y-m-d') . ' to ' . $endOfWeek->format('Y-m-d'),
            'total_rides' => Ride::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count(),
            'completed_rides' => Ride::whereBetween('created_at', [$startOfWeek, $endOfWeek])->where('status', 'completed')->count(),
            'total_revenue' => Ride::whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('fare'),
        ]);
    }

    /**
     * Get monthly statistics
     */
    public function getMonthlyStats()
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        return response()->json([
            'month' => now()->format('Y-m'),
            'total_rides' => Ride::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'completed_rides' => Ride::whereBetween('created_at', [$startOfMonth, $endOfMonth])->where('status', 'completed')->count(),
            'total_revenue' => Ride::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('fare'),
        ]);
    }
}
