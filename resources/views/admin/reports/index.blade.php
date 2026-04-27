@extends('layouts.app')

@section('page-content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Revenue</h5>
                <h2>${{ number_format($totalRevenue ?? 0, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Completed Rides</h5>
                <h2>{{ $completedRides ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Cancelled Rides</h5>
                <h2>{{ $cancelledRides ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Avg Rating</h5>
                <h2>{{ $avgRating ?? '5.0' }}/5</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Export Reports</h5>
    </div>
    <div class="card-body">
        <button class="btn btn-primary">Export Revenue Report</button>
        <button class="btn btn-success">Export Rides Report</button>
        <button class="btn btn-info">Export Users Report</button>
    </div>
</div>
@endsection
