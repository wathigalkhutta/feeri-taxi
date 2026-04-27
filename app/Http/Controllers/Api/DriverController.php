<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DriverController extends Controller
{
    /**
     * Get all drivers
     */
    public function index(Request $request)
    {
        $query = Driver::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $drivers = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $drivers->items(),
            'pagination' => [
                'total' => $drivers->total(),
                'per_page' => $drivers->perPage(),
                'current_page' => $drivers->currentPage(),
            ],
        ]);
    }

    /**
     * Create a new driver
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:drivers',
            'phone' => 'required|string|max:20',
            'car_type' => 'required|string',
            'car_number' => 'required|string|unique:drivers',
            'license_number' => 'required|string|unique:drivers',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $driver = Driver::create($request->all());

        return response()->json([
            'message' => 'Driver created successfully',
            'driver' => $driver,
        ], 201);
    }

    /**
     * Get a specific driver
     */
    public function show(Driver $driver)
    {
        return response()->json([
            'driver' => $driver,
        ]);
    }

    /**
     * Update a driver
     */
    public function update(Request $request, Driver $driver)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:drivers,email,' . $driver->id,
            'phone' => 'sometimes|string|max:20',
            'car_type' => 'sometimes|string',
            'car_number' => 'sometimes|string|unique:drivers,car_number,' . $driver->id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $driver->update($request->all());

        return response()->json([
            'message' => 'Driver updated successfully',
            'driver' => $driver,
        ]);
    }

    /**
     * Delete a driver
     */
    public function destroy(Driver $driver)
    {
        $driver->delete();

        return response()->json([
            'message' => 'Driver deleted successfully',
        ]);
    }

    /**
     * Get driver rides
     */
    public function getRides(Driver $driver)
    {
        $rides = $driver->rides()->paginate(15);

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
     * Get driver earnings
     */
    public function getEarnings(Driver $driver)
    {
        $earnings = $driver->rides()
            ->where('status', 'completed')
            ->sum('fare');

        return response()->json([
            'total_earnings' => $earnings,
            'rides_count' => $driver->rides()->count(),
            'average_rating' => $driver->average_rating,
        ]);
    }

    /**
     * Get driver ratings
     */
    public function getRatings(Driver $driver)
    {
        $ratings = $driver->ratings()->paginate(15);

        return response()->json([
            'data' => $ratings->items(),
            'average_rating' => $driver->average_rating,
            'pagination' => [
                'total' => $ratings->total(),
                'per_page' => $ratings->perPage(),
                'current_page' => $ratings->currentPage(),
            ],
        ]);
    }

    /**
     * Approve driver
     */
    public function approveDriver(Driver $driver)
    {
        $driver->update(['status' => 'approved']);

        return response()->json([
            'message' => 'Driver approved successfully',
            'driver' => $driver,
        ]);
    }

    /**
     * Reject driver
     */
    public function rejectDriver(Driver $driver)
    {
        $driver->update(['status' => 'rejected']);

        return response()->json([
            'message' => 'Driver rejected successfully',
            'driver' => $driver,
        ]);
    }

    /**
     * Suspend driver
     */
    public function suspendDriver(Driver $driver)
    {
        $driver->update(['status' => 'suspended']);

        return response()->json([
            'message' => 'Driver suspended successfully',
            'driver' => $driver,
        ]);
    }

    /**
     * Activate driver
     */
    public function activateDriver(Driver $driver)
    {
        $driver->update(['status' => 'active']);

        return response()->json([
            'message' => 'Driver activated successfully',
            'driver' => $driver,
        ]);
    }
}
