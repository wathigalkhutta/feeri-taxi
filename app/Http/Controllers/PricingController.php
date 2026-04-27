<?php

namespace App\Http\Controllers;

use App\Models\Pricing;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $pricings = Pricing::all();
        return view('admin.pricing.index', compact('pricings'));
    }

    public function create()
    {
        return view('admin.pricing.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_type' => 'required|string',
            'base_fare' => 'required|numeric',
            'per_km_rate' => 'required|numeric',
            'per_minute_rate' => 'required|numeric',
        ]);

        Pricing::create($request->all());
        return redirect()->route('pricing.index')->with('success', 'تم إضافة السعر بنجاح');
    }

    public function show(Pricing $pricing)
    {
        return view('admin.pricing.show', compact('pricing'));
    }

    public function edit(Pricing $pricing)
    {
        return view('admin.pricing.edit', compact('pricing'));
    }

    public function update(Request $request, Pricing $pricing)
    {
        $request->validate([
            'vehicle_type' => 'required|string',
            'base_fare' => 'required|numeric',
            'per_km_rate' => 'required|numeric',
            'per_minute_rate' => 'required|numeric',
        ]);

        $pricing->update($request->all());
        return redirect()->route('pricing.index')->with('success', 'تم تحديث السعر بنجاح');
    }

    public function destroy(Pricing $pricing)
    {
        $pricing->delete();
        return redirect()->route('pricing.index')->with('success', 'تم حذف السعر بنجاح');
    }
}
