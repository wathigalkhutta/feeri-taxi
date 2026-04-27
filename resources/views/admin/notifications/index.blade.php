@extends('layouts.app')

@section('page-content')
<div class="card">
    <div class="card-header">
        <h5>Notifications</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications ?? [] as $notification)
                        <tr>
                            <td>#{{ $notification->id }}</td>
                            <td>{{ $notification->user->name ?? 'N/A' }}</td>
                            <td>{{ $notification->title }}</td>
                            <td>{{ substr($notification->message, 0, 50) }}...</td>
                            <td><span class="badge bg-secondary">{{ $notification->type }}</span></td>
                            <td>
                                @if($notification->is_read)
                                    <span class="badge bg-success">Read</span>
                                @else
                                    <span class="badge bg-warning">Unread</span>
                                @endif
                            </td>
                            <td>{{ $notification->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No notifications found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
