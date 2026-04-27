<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['user', 'ride'])->paginate(15);
        $stats = [
            'total_payments' => Payment::sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->sum('amount'),
            'completed_payments' => Payment::where('status', 'completed')->sum('amount'),
        ];
        return view('admin.payments.index', compact('payments', 'stats'));
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }
}
