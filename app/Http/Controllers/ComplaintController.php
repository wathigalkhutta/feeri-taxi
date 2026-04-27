<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with(['ride', 'complainant', 'respondent'])->paginate(15);
        return view('admin.complaints.index', compact('complaints'));
    }

    public function show(Complaint $complaint)
    {
        return view('admin.complaints.show', compact('complaint'));
    }

    public function resolve(Request $request, Complaint $complaint)
    {
        $complaint->update([
            'status' => 'resolved',
            'resolution' => $request->input('resolution'),
            'resolved_at' => now(),
        ]);
        return redirect()->back()->with('success', 'تم حل الشكوى');
    }
}
