@extends('layouts.app')

@section('page-content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h2>{{ $totalUsers ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Active Drivers</h5>
                <h2>{{ $activeDrivers ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Rides</h5>
                <h2>{{ $totalRides ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Revenue</h5>
                <h2>${{ number_format($totalRevenue ?? 0, 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Recent Rides</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Driver</th>
                            <th>Status</th>
                            <th>Fare</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRides ?? [] as $ride)
                            <tr>
                                <td>#{{ $ride->id }}</td>
                                <td>{{ $ride->user->name ?? 'N/A' }}</td>
                                <td>{{ $ride->driver->user->name ?? 'N/A' }}</td>
                                <td><span class="badge bg-success">{{ $ride->status }}</span></td>
                                <td>${{ number_format($ride->fare, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">No rides found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Quick Stats</div>
            <div class="card-body">
                <p><strong>Avg Rating:</strong> {{ $avgRating ?? 'N/A' }}</p>
                <p><strong>Completed Rides:</strong> {{ $completedRides ?? 0 }}</p>
                <p><strong>Cancelled Rides:</strong> {{ $cancelledRides ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
