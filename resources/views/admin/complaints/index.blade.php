@extends('layouts.app')

@section('page-content')
<div class="card">
    <div class="card-header">
        <h5>Complaints Management</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints ?? [] as $complaint)
                        <tr>
                            <td>#{{ $complaint->id }}</td>
                            <td>{{ $complaint->user->name ?? 'N/A' }}</td>
                            <td><span class="badge bg-warning">{{ $complaint->type }}</span></td>
                            <td>{{ substr($complaint->title, 0, 30) }}...</td>
                            <td>
                                @if($complaint->status === 'resolved')
                                    <span class="badge bg-success">Resolved</span>
                                @elseif($complaint->status === 'open')
                                    <span class="badge bg-danger">Open</span>
                                @else
                                    <span class="badge bg-info">In Progress</span>
                                @endif
                            </td>
                            <td>{{ $complaint->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No complaints found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
