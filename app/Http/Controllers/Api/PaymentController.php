<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Get all payments
     */
    public function index(Request $request)
    {
        $query = Payment::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('method')) {
            $query->where('method', $request->method);
        }

        $payments = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $payments->items(),
            'pagination' => [
                'total' => $payments->total(),
                'per_page' => $payments->perPage(),
                'current_page' => $payments->currentPage(),
            ],
        ]);
    }

    /**
     * Get a specific payment
     */
    public function show(Payment $payment)
    {
        return response()->json([
            'payment' => $payment->load(['ride', 'user']),
        ]);
    }

    /**
     * Refund a payment
     */
    public function refundPayment(Payment $payment)
    {
        if ($payment->status !== 'completed') {
            return response()->json(['message' => 'Cannot refund this payment'], 400);
        }

        $payment->update(['status' => 'refunded']);

        return response()->json([
            'message' => 'Payment refunded successfully',
            'payment' => $payment,
        ]);
    }

    /**
     * Approve a payment
     */
    public function approvePayment(Payment $payment)
    {
        $payment->update(['status' => 'completed']);

        return response()->json([
            'message' => 'Payment approved successfully',
            'payment' => $payment,
        ]);
    }

    /**
     * Reject a payment
     */
    public function rejectPayment(Payment $payment)
    {
        $payment->update(['status' => 'failed']);

        return response()->json([
            'message' => 'Payment rejected successfully',
            'payment' => $payment,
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
            'total_payments' => Payment::whereDate('created_at', $today)->count(),
            'completed_payments' => Payment::whereDate('created_at', $today)->where('status', 'completed')->count(),
            'failed_payments' => Payment::whereDate('created_at', $today)->where('status', 'failed')->count(),
            'total_amount' => Payment::whereDate('created_at', $today)->sum('amount'),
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
            'total_payments' => Payment::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count(),
            'completed_payments' => Payment::whereBetween('created_at', [$startOfWeek, $endOfWeek])->where('status', 'completed')->count(),
            'total_amount' => Payment::whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('amount'),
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
            'total_payments' => Payment::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'completed_payments' => Payment::whereBetween('created_at', [$startOfMonth, $endOfMonth])->where('status', 'completed')->count(),
            'total_amount' => Payment::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('amount'),
        ]);
    }
}
