@extends('layouts.app')

@section('page-content')
<div class="card">
    <div class="card-header">
        <h5>Support Tickets</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Ticket #</th>
                        <th>User</th>
                        <th>Subject</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets ?? [] as $ticket)
                        <tr>
                            <td>{{ $ticket->ticket_number ?? '#' . $ticket->id }}</td>
                            <td>{{ $ticket->user->name ?? 'N/A' }}</td>
                            <td>{{ substr($ticket->subject, 0, 30) }}...</td>
                            <td>
                                @if($ticket->priority === 'urgent')
                                    <span class="badge bg-danger">Urgent</span>
                                @elseif($ticket->priority === 'high')
                                    <span class="badge bg-warning">High</span>
                                @else
                                    <span class="badge bg-info">{{ $ticket->priority }}</span>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary">{{ $ticket->status }}</span></td>
                            <td>{{ $ticket->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info">Reply</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No tickets found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
