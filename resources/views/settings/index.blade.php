@extends('layouts.app')

@section('page-content')
<div class="card">
    <div class="card-header">
        <h5>Global Settings</h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Application Name</label>
                    <input type="text" class="form-control" name="app_name" value="{{ $settings['app_name'] ?? 'RideShare' }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Default Currency</label>
                    <select class="form-select" name="currency" required>
                        <option value="USD" {{ ($settings['currency'] ?? '') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="EUR" {{ ($settings['currency'] ?? '') === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                        <option value="SAR" {{ ($settings['currency'] ?? '') === 'SAR' ? 'selected' : '' }}>SAR (﷼)</option>
                        <option value="AED" {{ ($settings['currency'] ?? '') === 'AED' ? 'selected' : '' }}>AED (د.إ)</option>
                        <option value="EGP" {{ ($settings['currency'] ?? '') === 'EGP' ? 'selected' : '' }}>EGP (£)</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Default Country</label>
                    <input type="text" class="form-control" name="country" value="{{ $settings['country'] ?? '' }}" placeholder="e.g., Saudi Arabia">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Commission Rate (%)</label>
                    <input type="number" class="form-control" name="commission_rate" value="{{ $settings['commission_rate'] ?? 15 }}" step="0.01" min="0" max="100">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Minimum Ride Fare</label>
                    <input type="number" class="form-control" name="min_fare" value="{{ $settings['min_fare'] ?? 2.50 }}" step="0.01" min="0">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Maximum Ride Fare</label>
                    <input type="number" class="form-control" name="max_fare" value="{{ $settings['max_fare'] ?? 500 }}" step="0.01" min="0">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Application Logo</label>
                <input type="file" class="form-control" name="app_logo" accept="image/*">
                @if(isset($settings['logo_url']))
                    <small class="text-muted">Current: <a href="{{ $settings['logo_url'] }}" target="_blank">View Logo</a></small>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Support Email</label>
                <input type="email" class="form-control" name="support_email" value="{{ $settings['support_email'] ?? '' }}" placeholder="support@rideshare.com">
            </div>

            <div class="mb-3">
                <label class="form-label">Support Phone</label>
                <input type="tel" class="form-control" name="support_phone" value="{{ $settings['support_phone'] ?? '' }}" placeholder="+1234567890">
            </div>

            <div class="mb-3">
                <label class="form-label">Terms & Conditions URL</label>
                <input type="url" class="form-control" name="terms_url" value="{{ $settings['terms_url'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Privacy Policy URL</label>
                <input type="url" class="form-control" name="privacy_url" value="{{ $settings['privacy_url'] ?? '' }}">
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="enable_scheduling" id="enable_scheduling" {{ ($settings['enable_scheduling'] ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="enable_scheduling">
                        Enable Ride Scheduling
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="enable_split_fare" id="enable_split_fare" {{ ($settings['enable_split_fare'] ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="enable_split_fare">
                        Enable Split Fare
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="enable_loyalty_points" id="enable_loyalty_points" {{ ($settings['enable_loyalty_points'] ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="enable_loyalty_points">
                        Enable Loyalty Points Program
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Loyalty Points Per Dollar</label>
                <input type="number" class="form-control" name="loyalty_points_ratio" value="{{ $settings['loyalty_points_ratio'] ?? 1 }}" step="0.01" min="0">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Settings</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
