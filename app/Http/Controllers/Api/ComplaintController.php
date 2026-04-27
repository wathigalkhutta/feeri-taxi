<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ComplaintController extends Controller
{
    /**
     * Get all complaints
     */
    public function index(Request $request)
    {
        $query = Complaint::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $complaints = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $complaints->items(),
            'pagination' => [
                'total' => $complaints->total(),
                'per_page' => $complaints->perPage(),
                'current_page' => $complaints->currentPage(),
            ],
        ]);
    }

    /**
     * Create a new complaint
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:driver_behavior,vehicle_condition,payment_issue,other',
            'user_id' => 'required|exists:users,id',
            'ride_id' => 'sometimes|exists:rides,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $complaint = Complaint::create($request->all());

        return response()->json([
            'message' => 'Complaint created successfully',
            'complaint' => $complaint,
        ], 201);
    }

    /**
     * Get a specific complaint
     */
    public function show(Complaint $complaint)
    {
        return response()->json([
            'complaint' => $complaint->load(['user', 'ride']),
        ]);
    }

    /**
     * Update a complaint
     */
    public function update(Request $request, Complaint $complaint)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'type' => 'sometimes|in:driver_behavior,vehicle_condition,payment_issue,other',
            'status' => 'sometimes|in:open,investigating,resolved,closed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $complaint->update($request->all());

        return response()->json([
            'message' => 'Complaint updated successfully',
            'complaint' => $complaint,
        ]);
    }

    /**
     * Resolve a complaint
     */
    public function resolveComplaint(Complaint $complaint)
    {
        $complaint->update(['status' => 'resolved']);

        return response()->json([
            'message' => 'Complaint resolved successfully',
            'complaint' => $complaint,
        ]);
    }

    /**
     * Reject a complaint
     */
    public function rejectComplaint(Complaint $complaint)
    {
        $complaint->update(['status' => 'closed']);

        return response()->json([
            'message' => 'Complaint rejected successfully',
            'complaint' => $complaint,
        ]);
    }
}
