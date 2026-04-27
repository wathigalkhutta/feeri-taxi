<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::with('user')->paginate(15);
        return view('admin.support.index', compact('tickets'));
    }

    public function show(SupportTicket $ticket)
    {
        return view('admin.support.show', compact('ticket'));
    }

    public function resolve(Request $request, SupportTicket $ticket)
    {
        $ticket->update([
            'status' => 'resolved',
            'resolution' => $request->input('resolution'),
            'resolved_at' => now(),
        ]);
        return redirect()->back()->with('success', 'تم حل التذكرة');
    }
}
