@extends('layouts.app')

@section('page-content')
<div class="card">
    <div class="card-header">
        <h5>Rides Management</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Driver</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Fare</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rides ?? [] as $ride)
                        <tr>
                            <td>#{{ $ride->id }}</td>
                            <td>{{ $ride->user->name ?? 'N/A' }}</td>
                            <td>{{ $ride->driver->user->name ?? 'N/A' }}</td>
                            <td>{{ substr($ride->pickup_location, 0, 20) }}...</td>
                            <td>{{ substr($ride->dropoff_location, 0, 20) }}...</td>
                            <td>${{ number_format($ride->fare, 2) }}</td>
                            <td><span class="badge bg-info">{{ $ride->status }}</span></td>
                            <td>{{ $ride->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No rides found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
