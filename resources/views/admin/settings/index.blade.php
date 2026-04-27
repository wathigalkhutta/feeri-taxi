@extends('layouts.app')

@section('page-content')
<div class="card">
    <div class="card-header">
        <h5>Application Settings</h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" value="{{ $settings['app_name'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Currency</label>
                    <select class="form-select" name="currency">
                        <option value="USD" {{ ($settings['currency'] ?? '') === 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="EUR" {{ ($settings['currency'] ?? '') === 'EUR' ? 'selected' : '' }}>EUR</option>
                        <option value="SAR" {{ ($settings['currency'] ?? '') === 'SAR' ? 'selected' : '' }}>SAR</option>
                        <option value="AED" {{ ($settings['currency'] ?? '') === 'AED' ? 'selected' : '' }}>AED</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Country</label>
                    <input type="text" class="form-control" name="country" value="{{ $settings['country'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Commission Rate (%)</label>
                    <input type="number" class="form-control" name="commission_rate" value="{{ $settings['commission_rate'] ?? 10 }}" step="0.01">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">App Logo</label>
                <input type="file" class="form-control" name="app_logo" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
</div>
@endsection
