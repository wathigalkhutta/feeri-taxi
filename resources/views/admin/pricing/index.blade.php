@extends('layouts.app')

@section('page-content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Pricing Management</h5>
        <a href="#" class="btn btn-primary btn-sm">Add Car Type</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Car Type</th>
                        <th>Base Fare</th>
                        <th>Per KM</th>
                        <th>Per Minute</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carTypes ?? [] as $carType)
                        <tr>
                            <td>{{ $carType->name ?? 'N/A' }}</td>
                            <td>${{ number_format($carType->base_fare ?? 0, 2) }}</td>
                            <td>${{ number_format($carType->per_km_rate ?? 0, 2) }}</td>
                            <td>${{ number_format($carType->per_minute_rate ?? 0, 2) }}</td>
                            <td>{{ $carType->capacity ?? 'N/A' }} seats</td>
                            <td>
                                @if($carType->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                <a href="#" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No car types found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
