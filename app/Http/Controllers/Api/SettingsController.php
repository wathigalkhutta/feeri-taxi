<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\CarType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    /**
     * Get all settings
     */
    public function getSettings()
    {
        $settings = Setting::all()->pluck('value', 'key');

        return response()->json([
            'settings' => $settings,
        ]);
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_name' => 'sometimes|string|max:255',
            'app_email' => 'sometimes|email',
            'app_phone' => 'sometimes|string|max:20',
            'currency' => 'sometimes|string|max:3',
            'country' => 'sometimes|string|max:2',
            'commission_rate' => 'sometimes|numeric|min:0|max:100',
            'min_ride_fare' => 'sometimes|numeric|min:0',
            'base_fare' => 'sometimes|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        foreach ($request->all() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return response()->json([
            'message' => 'Settings updated successfully',
        ]);
    }

    /**
     * Upload logo
     */
    public function uploadLogo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $path = $request->file('logo')->store('logos', 'public');
        Setting::updateOrCreate(['key' => 'logo'], ['value' => $path]);

        return response()->json([
            'message' => 'Logo uploaded successfully',
            'logo_path' => $path,
        ]);
    }

    /**
     * Upload banner
     */
    public function uploadBanner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'banner' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $path = $request->file('banner')->store('banners', 'public');
        Setting::updateOrCreate(['key' => 'banner'], ['value' => $path]);

        return response()->json([
            'message' => 'Banner uploaded successfully',
            'banner_path' => $path,
        ]);
    }

    /**
     * Get currencies list
     */
    public function getCurrencies()
    {
        $currencies = [
            'USD' => 'US Dollar',
            'EUR' => 'Euro',
            'GBP' => 'British Pound',
            'SAR' => 'Saudi Riyal',
            'AED' => 'UAE Dirham',
            'EGP' => 'Egyptian Pound',
            'KWD' => 'Kuwaiti Dinar',
            'QAR' => 'Qatari Riyal',
        ];

        return response()->json([
            'currencies' => $currencies,
        ]);
    }

    /**
     * Get countries list
     */
    public function getCountries()
    {
        $countries = [
            'SA' => 'Saudi Arabia',
            'AE' => 'United Arab Emirates',
            'EG' => 'Egypt',
            'KW' => 'Kuwait',
            'QA' => 'Qatar',
            'BH' => 'Bahrain',
            'OM' => 'Oman',
            'JO' => 'Jordan',
        ];

        return response()->json([
            'countries' => $countries,
        ]);
    }

    /**
     * Get car types
     */
    public function getCarTypes()
    {
        $carTypes = CarType::all();

        return response()->json([
            'data' => $carTypes,
        ]);
    }

    /**
     * Create car type
     */
    public function createCarType(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:car_types',
            'base_fare' => 'required|numeric|min:0',
            'per_km_rate' => 'required|numeric|min:0',
            'per_minute_rate' => 'required|numeric|min:0',
            'description' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $carType = CarType::create($request->all());

        return response()->json([
            'message' => 'Car type created successfully',
            'car_type' => $carType,
        ], 201);
    }

    /**
     * Update car type
     */
    public function updateCarType(Request $request, CarType $carType)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255|unique:car_types,name,' . $carType->id,
            'base_fare' => 'sometimes|numeric|min:0',
            'per_km_rate' => 'sometimes|numeric|min:0',
            'per_minute_rate' => 'sometimes|numeric|min:0',
            'description' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $carType->update($request->all());

        return response()->json([
            'message' => 'Car type updated successfully',
            'car_type' => $carType,
        ]);
    }

    /**
     * Delete car type
     */
    public function deleteCarType(CarType $carType)
    {
        $carType->delete();

        return response()->json([
            'message' => 'Car type deleted successfully',
        ]);
    }
}
