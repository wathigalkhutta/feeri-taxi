@extends('layouts.app')

@section('page-content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Drivers Management</h5>
        <a href="#" class="btn btn-primary btn-sm">Add Driver</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Vehicle</th>
                        <th>Rating</th>
                        <th>Rides</th>
                        <th>Earnings</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers ?? [] as $driver)
                        <tr>
                            <td>#{{ $driver->id }}</td>
                            <td>{{ $driver->user->name ?? 'N/A' }}</td>
                            <td>{{ $driver->vehicle_model }} ({{ $driver->vehicle_number }})</td>
                            <td><span class="badge bg-warning">{{ $driver->rating }}/5</span></td>
                            <td>{{ $driver->total_rides }}</td>
                            <td>${{ number_format($driver->total_earnings, 2) }}</td>
                            <td>
                                @if($driver->status === 'available')
                                    <span class="badge bg-success">Available</span>
                                @elseif($driver->status === 'busy')
                                    <span class="badge bg-warning">Busy</span>
                                @else
                                    <span class="badge bg-secondary">Offline</span>
                                @endif
                            </td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info">View</a>
                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No drivers found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
