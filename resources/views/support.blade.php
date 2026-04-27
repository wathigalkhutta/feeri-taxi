@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-headset me-2"></i>
                    <span>{{ __('tickets.support_tickets') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-ticket-alt me-1"></i>{{ __('tickets.tickets') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary rounded-pill px-4" id="exportTickets">
                    <i class="fas fa-download me-2"></i>{{ __('tickets.export_tickets') }}
                </button>
                <button class="btn btn-gradient-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#createTicketModal">
                    <i class="fas fa-plus-circle me-2"></i>{{ __('tickets.new_ticket') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('tickets.total_tickets') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($totalTickets ?? count($tickets ?? [])) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-ticket-alt fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-red">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('tickets.open_tickets') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($openTickets ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-envelope-open fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('tickets.resolved_tickets') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($resolvedTickets ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-check-circle fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-orange">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('tickets.avg_response_time') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ $avgResponseTime ?? '2.5' }}h</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-clock fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-lg-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control search-input rounded-pill" 
                           placeholder="{{ __('tickets.search_tickets') }}...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="statusFilter">
                    <option value="all">{{ __('tickets.all_status') }}</option>
                    <option value="open">{{ __('tickets.open') }}</option>
                    <option value="in_progress">{{ __('tickets.in_progress') }}</option>
                    <option value="resolved">{{ __('tickets.resolved') }}</option>
                    <option value="closed">{{ __('tickets.closed') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="priorityFilter">
                    <option value="all">{{ __('tickets.all_priorities') }}</option>
                    <option value="low">{{ __('tickets.low') }}</option>
                    <option value="medium">{{ __('tickets.medium') }}</option>
                    <option value="high">{{ __('tickets.high') }}</option>
                    <option value="urgent">{{ __('tickets.urgent') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary rounded-pill w-100" id="refreshBtn">
                        <i class="fas fa-sync-alt me-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tickets Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list-check me-2 text-primary"></i>{{ __('tickets.tickets_list') }}
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ count($tickets ?? []) }} {{ __('tickets.records') }}
                </span>
                <button class="btn btn-sm btn-link text-decoration-none" id="refreshTable">
                    <i class="fas fa-rotate-right"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="ticketsTable">
                <thead class="bg-light">
                    <tr class="text-muted">
                        <th class="ps-4" style="width: 60px">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>{{ __('tickets.ticket_no') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="ticket"></i></th>
                        <th>{{ __('tickets.user') }}</th>
                        <th>{{ __('tickets.subject') }}</th>
                        <th>{{ __('tickets.priority') }}</th>
                        <th>{{ __('tickets.status') }}</th>
                        <th>{{ __('tickets.last_reply') }}</th>
                        <th>{{ __('tickets.date') }}</th>
                        <th class="text-center pe-4">{{ __('tickets.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets ?? [] as $ticket)
                    <tr class="ticket-row" data-status="{{ $ticket->status ?? 'open' }}" data-priority="{{ $ticket->priority ?? 'medium' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input ticket-checkbox" data-id="{{ $ticket->id }}">
                        </td>
                        <td class="fw-semibold text-primary">
                            <i class="fas fa-hashtag fa-xs text-muted me-1"></i>{{ $ticket->ticket_number ?? '#' . $ticket->id }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($ticket->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $ticket->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $ticket->user->email ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="subject-cell">
                                <div class="fw-semibold">{{ Str::limit($ticket->subject ?? 'N/A', 35) }}</div>
                                <small class="text-muted">{{ Str::limit($ticket->description ?? '', 40) }}</small>
                            </div>
                        </td>
                        <td>
                            @php
                                $priorityConfig = [
                                    'urgent' => ['class' => 'bg-danger', 'icon' => 'fa-bell', 'text' => __('tickets.urgent'), 'bg-light' => 'danger'],
                                    'high' => ['class' => 'bg-warning', 'icon' => 'fa-arrow-up', 'text' => __('tickets.high'), 'bg-light' => 'warning'],
                                    'medium' => ['class' => 'bg-info', 'icon' => 'fa-minus', 'text' => __('tickets.medium'), 'bg-light' => 'info'],
                                    'low' => ['class' => 'bg-success', 'icon' => 'fa-arrow-down', 'text' => __('tickets.low'), 'bg-light' => 'success'],
                                ];
                                $config = $priorityConfig[$ticket->priority ?? 'medium'] ?? $priorityConfig['medium'];
                            @endphp
                            <span class="badge {{ $config['class'] }} bg-opacity-10 text-{{ $config['bg-light'] }} rounded-pill px-3 py-2">
                                <i class="fas {{ $config['icon'] }} me-1"></i> {{ $config['text'] }}
                            </span>
                        </td>
                        <td>
                            @php
                                $statusConfig = [
                                    'open' => ['class' => 'bg-danger', 'icon' => 'fa-circle', 'text' => __('tickets.open')],
                                    'in_progress' => ['class' => 'bg-warning', 'icon' => 'fa-spinner fa-pulse', 'text' => __('tickets.in_progress')],
                                    'resolved' => ['class' => 'bg-success', 'icon' => 'fa-check-circle', 'text' => __('tickets.resolved')],
                                    'closed' => ['class' => 'bg-secondary', 'icon' => 'fa-lock', 'text' => __('tickets.closed')],
                                ];
                                $statusConf = $statusConfig[$ticket->status ?? 'open'] ?? $statusConfig['open'];
                            @endphp
                            <span class="badge {{ $statusConf['class'] }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusConf['class']) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $statusConf['icon'] }} me-1"></i> {{ $statusConf['text'] }}
                            </span>
                        </td>
                        <td>
                            <div class="small">
                                @if($ticket->last_reply_at)
                                    <i class="fas fa-reply-all me-1 text-muted"></i>
                                    {{ $ticket->last_reply_at->diffForHumans() }}
                                @else
                                    <span class="text-muted">{{ __('tickets.no_reply_yet') }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="small">
                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                {{ $ticket->created_at ? $ticket->created_at->format('M d, Y') : 'N/A' }}
                            </div>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $ticket->created_at ? $ticket->created_at->format('h:i A') : '' }}
                            </small>
                        </td>
                        <td class="text-center pe-4">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill me-1 px-3 view-ticket" 
                                        data-id="{{ $ticket->id }}"
                                        data-ticket-number="{{ $ticket->ticket_number ?? '#' . $ticket->id }}"
                                        data-user="{{ $ticket->user->name ?? 'N/A' }}"
                                        data-user-email="{{ $ticket->user->email ?? '' }}"
                                        data-subject="{{ $ticket->subject }}"
                                        data-description="{{ $ticket->description }}"
                                        data-priority="{{ $ticket->priority }}"
                                        data-status="{{ $ticket->status }}"
                                        data-created="{{ $ticket->created_at }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewTicketModal"
                                        title="{{ __('tickets.view_details') }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill me-1 px-3 reply-ticket"
                                        data-id="{{ $ticket->id }}"
                                        data-ticket-number="{{ $ticket->ticket_number ?? '#' . $ticket->id }}"
                                        data-subject="{{ $ticket->subject }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#replyTicketModal"
                                        title="{{ __('tickets.reply') }}">
                                    <i class="fas fa-reply"></i>
                                </button>
                                @if($ticket->status !== 'resolved' && $ticket->status !== 'closed')
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-1 px-3 resolve-ticket"
                                        data-id="{{ $ticket->id }}"
                                        title="{{ __('tickets.mark_resolved') }}">
                                    <i class="fas fa-check-double"></i>
                                </button>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 delete-ticket"
                                        data-id="{{ $ticket->id }}"
                                        title="{{ __('tickets.delete') }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="fas fa-ticket-alt fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted mb-0">{{ __('tickets.no_tickets_found') }}</p>
                                <button class="btn btn-sm btn-primary mt-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#createTicketModal">
                                    <i class="fas fa-plus me-1"></i>{{ __('tickets.create_first_ticket') }}
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if(isset($tickets) && method_exists($tickets, 'links'))
    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
        {{ $tickets->links() }}
    </div>
    @endif
</div>

<!-- View Ticket Modal -->
<div class="modal fade" id="viewTicketModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-ticket-alt me-2"></i>{{ __('tickets.ticket_details') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="ticket-details">
                    <!-- Dynamic content will be inserted here -->
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.close') }}
                </button>
                <button type="button" class="btn btn-success rounded-pill px-4 reply-from-modal">
                    <i class="fas fa-reply me-2"></i>{{ __('tickets.reply') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reply Ticket Modal -->
<div class="modal fade" id="replyTicketModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-success text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-reply-all me-2"></i>{{ __('tickets.reply_to_ticket') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="replyTicketForm">
                @csrf
                <div class="modal-body p-4">
                    <input type="hidden" name="ticket_id" id="replyTicketId">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('tickets.ticket_subject') }}</label>
                        <input type="text" class="form-control rounded-3 bg-light" id="replySubject" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('tickets.your_reply') }}</label>
                        <textarea class="form-control rounded-3" name="reply" rows="5" 
                                  placeholder="{{ __('tickets.write_reply_here') }}..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('tickets.attach_file') }}</label>
                        <input type="file" class="form-control rounded-3" name="attachment" accept="image/*,.pdf,.doc,.txt">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="close_ticket" id="closeTicket">
                        <label class="form-check-label" for="closeTicket">
                            {{ __('tickets.close_ticket_after_reply') }}
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gradient-success rounded-pill px-4">
                        <i class="fas fa-paper-plane me-2"></i>{{ __('tickets.send_reply') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Ticket Modal -->
<div class="modal fade" id="createTicketModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-plus-circle me-2"></i>{{ __('tickets.create_new_ticket') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createTicketForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('tickets.user') }}</label>
                            <select class="form-select rounded-3" name="user_id" required>
                                <option value="">{{ __('tickets.select_user') }}</option>
                                <!-- User options will be populated dynamically -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('tickets.priority') }}</label>
                            <select class="form-select rounded-3" name="priority" required>
                                <option value="low">{{ __('tickets.low') }}</option>
                                <option value="medium" selected>{{ __('tickets.medium') }}</option>
                                <option value="high">{{ __('tickets.high') }}</option>
                                <option value="urgent">{{ __('tickets.urgent') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('tickets.subject') }}</label>
                            <input type="text" class="form-control rounded-3" name="subject" required 
                                   placeholder="{{ __('tickets.enter_subject') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('tickets.description') }}</label>
                            <textarea class="form-control rounded-3" name="description" rows="5" required 
                                      placeholder="{{ __('tickets.enter_description') }}"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('tickets.attachments') }}</label>
                            <input type="file" class="form-control rounded-3" name="attachments[]" multiple>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gradient-primary rounded-pill px-4">
                        <i class="fas fa-paper-plane me-2"></i>{{ __('tickets.submit_ticket') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Actions Bar -->
<div class="fixed-bottom-actions" id="bulkActions" style="display: none;">
    <div class="container">
        <div class="bulk-actions-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <span id="selectedCount">0</span> {{ __('tickets.tickets_selected') }}
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-sm btn-success rounded-pill bulk-resolve">
                        <i class="fas fa-check-double me-1"></i> {{ __('tickets.resolve_selected') }}
                    </button>
                    <button class="btn btn-sm btn-warning rounded-pill bulk-in-progress">
                        <i class="fas fa-spinner me-1"></i> {{ __('tickets.mark_in_progress_bulk') }}
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill bulk-delete">
                        <i class="fas fa-trash me-1"></i> {{ __('tickets.delete_selected') }}
                    </button>
                    <button class="btn btn-sm btn-secondary rounded-pill" id="closeBulkActions">
                        <i class="fas fa-times me-1"></i> {{ __('common.close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .btn-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-gradient-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
        color: white;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    
    .bg-gradient-blue {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }
    
    .bg-gradient-red {
        background: linear-gradient(135deg, #f12711 0%, #f5af19 100%);
    }
    
    .bg-gradient-green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    
    .bg-gradient-orange {
        background: linear-gradient(135deg, #ee5a24 0%, #f39c12 100%);
    }
    
    .stat-card-mini {
        padding: 1rem 1.25rem;
        border-radius: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .stat-card-mini:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .stat-icon-mini {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.15);
        border-radius: 15px;
    }
    
    .search-wrapper {
        position: relative;
    }
    
    .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        z-index: 10;
    }
    
    .search-input {
        padding-left: 45px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .avatar-circle {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
    }
    
    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }
    
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
    
    .subject-cell {
        max-width: 250px;
    }
    
    .fixed-bottom-actions {
        position: fixed;
        bottom: 20px;
        left: 0;
        right: 0;
        z-index: 1000;
        animation: slideUp 0.3s ease-out;
    }
    
    .bulk-actions-card {
        background: white;
        border-radius: 1rem;
        padding: 1rem 1.5rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    @keyframes slideUp {
        from {
            transform: translateY(100px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .ticket-row {
        transition: all 0.2s ease;
    }
    
    .ticket-row:hover {
        background-color: #f9fafb;
    }
    
    @media (max-width: 768px) {
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .stat-card-mini h3 {
            font-size: 1.25rem;
        }
        
        .subject-cell {
            max-width: 150px;
        }
    }
</style>

<script>
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const ticketCheckboxes = document.querySelectorAll('.ticket-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.ticket-checkbox:checked');
        const count = checked.length;
        selectedCountSpan.textContent = count;
        bulkActions.style.display = count > 0 ? 'block' : 'none';
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            ticketCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    ticketCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    document.getElementById('closeBulkActions')?.addEventListener('click', () => {
        bulkActions.style.display = 'none';
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        ticketCheckboxes.forEach(cb => cb.checked = false);
    });
    
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#ticketsTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        const status = this.value;
        const rows = document.querySelectorAll('#ticketsTable tbody tr');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === status ? '' : 'none';
            }
        });
    });
    
    // Priority filter
    document.getElementById('priorityFilter')?.addEventListener('change', function() {
        const priority = this.value;
        const rows = document.querySelectorAll('#ticketsTable tbody tr');
        
        rows.forEach(row => {
            if (priority === 'all') {
                row.style.display = '';
            } else {
                const rowPriority = row.getAttribute('data-priority');
                row.style.display = rowPriority === priority ? '' : 'none';
            }
        });
    });
    
    // View ticket details
    document.querySelectorAll('.view-ticket').forEach(btn => {
        btn.addEventListener('click', function() {
            const details = {
                id: this.dataset.id,
                ticketNumber: this.dataset.ticketNumber,
                user: this.dataset.user,
                userEmail: this.dataset.userEmail,
                subject: this.dataset.subject,
                description: this.dataset.description,
                priority: this.dataset.priority,
                status: this.dataset.status,
                created: this.dataset.created
            };
            
            const priorityClass = details.priority === 'urgent' ? 'danger' : 
                                 (details.priority === 'high' ? 'warning' : 
                                 (details.priority === 'medium' ? 'info' : 'success'));
            
            const statusClass = details.status === 'open' ? 'danger' : 
                               (details.status === 'in_progress' ? 'warning' : 
                               (details.status === 'resolved' ? 'success' : 'secondary'));
            
            const modalBody = document.querySelector('#viewTicketModal .ticket-details');
            modalBody.innerHTML = `
                <div class="text-center mb-4">
                    <div class="ticket-icon mb-3">
                        <i class="fas fa-ticket-alt fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">${details.ticketNumber}</h4>
                    <span class="badge bg-${priorityClass} bg-opacity-10 text-${priorityClass} rounded-pill px-3 py-2 me-2">
                        <i class="fas ${details.priority === 'urgent' ? 'fa-bell' : (details.priority === 'high' ? 'fa-arrow-up' : (details.priority === 'medium' ? 'fa-minus' : 'fa-arrow-down'))} me-1"></i>
                        ${details.priority}
                    </span>
                    <span class="badge bg-${statusClass} bg-opacity-10 text-${statusClass} rounded-pill px-3 py-2">
                        <i class="fas ${details.status === 'open' ? 'fa-circle' : (details.status === 'in_progress' ? 'fa-spinner' : (details.status === 'resolved' ? 'fa-check-circle' : 'fa-lock'))} me-1"></i>
                        ${details.status}
                    </span>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="fas fa-user me-1"></i> {{ __('tickets.user') }}</label>
                            <div class="fw-semibold">${details.user}</div>
                            <small class="text-muted">${details.userEmail}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="far fa-calendar-alt me-1"></i> {{ __('tickets.created') }}</label>
                            <div class="fw-semibold">${new Date(details.created).toLocaleString()}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="fas fa-heading me-1"></i> {{ __('tickets.subject') }}</label>
                            <div class="fw-semibold">${details.subject}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="fas fa-align-left me-1"></i> {{ __('tickets.description') }}</label>
                            <div class="fw-semibold">${details.description || '{{ __("tickets.no_description") }}'}</div>
                        </div>
                    </div>
                </div>
            `;
        });
    });
    
    // Reply to ticket
    document.querySelectorAll('.reply-ticket').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('replyTicketId').value = this.dataset.id;
            document.getElementById('replySubject').value = this.dataset.subject;
        });
    });
    
    document.querySelector('.reply-from-modal')?.addEventListener('click', function() {
        const ticketId = document.querySelector('#viewTicketModal .reply-from-modal').getAttribute('data-id');
        if (ticketId) {
            bootstrap.Modal.getInstance(document.getElementById('viewTicketModal')).hide();
            document.getElementById('replyTicketId').value = ticketId;
            new bootstrap.Modal(document.getElementById('replyTicketModal')).show();
        }
    });
    
    // Resolve ticket
    document.querySelectorAll('.resolve-ticket').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('{{ __("tickets.resolve_confirm") }}')) {
                alert('{{ __("tickets.ticket_resolved") }}');
                location.reload();
            }
        });
    });
    
    // Delete ticket
    document.querySelectorAll('.delete-ticket').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('{{ __("tickets.delete_confirm") }}')) {
                alert('{{ __("tickets.ticket_deleted") }}');
                location.reload();
            }
        });
    });
    
    // Bulk actions
    document.querySelectorAll('.bulk-resolve, .bulk-in-progress, .bulk-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.classList.contains('bulk-resolve') ? 'resolved' :
                          this.classList.contains('bulk-in-progress') ? 'marked in progress' : 'deleted';
            alert(`{{ __("tickets.bulk_action") }}: ${action}`);
        });
    });
    
    // Export functionality
    document.getElementById('exportTickets')?.addEventListener('click', () => {
        alert('{{ __("tickets.export_preparing") }}');
    });
    
    // Refresh button
    document.getElementById('refreshTable')?.addEventListener('click', () => {
        location.reload();
    });
    
    document.getElementById('refreshBtn')?.addEventListener('click', () => {
        location.reload();
    });
    
    // Reply form submission
    document.getElementById('replyTicketForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('{{ __("tickets.reply_sent") }}');
        bootstrap.Modal.getInstance(document.getElementById('replyTicketModal')).hide();
        location.reload();
    });
    
    // Create ticket form submission
    document.getElementById('createTicketForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('{{ __("tickets.ticket_created") }}');
        bootstrap.Modal.getInstance(document.getElementById('createTicketModal')).hide();
        location.reload();
    });
</script>
@endsection