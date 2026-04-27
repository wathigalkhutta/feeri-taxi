<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::first() ?? new Setting();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'app_description' => 'nullable|string',
            'country' => 'required|string|max:100',
            'currency' => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:5',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'support_email' => 'required|email',
            'support_phone' => 'required|string',
            'theme_color' => 'nullable|string',
            'maintenance_mode' => 'nullable|boolean',
        ]);

        $setting = Setting::first() ?? new Setting();
        
        if ($request->hasFile('app_logo')) {
            $path = $request->file('app_logo')->store('logos', 'public');
            $validated['app_logo'] = $path;
        }

        $setting->fill($validated)->save();

        return redirect()->back()->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}
