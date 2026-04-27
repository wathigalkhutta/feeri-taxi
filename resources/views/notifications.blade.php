@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-bell me-2"></i>
                    <span>{{ __('notifications.notifications_center') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-bell me-1"></i>{{ __('notifications.notifications') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary rounded-pill px-4" id="markAllRead">
                    <i class="fas fa-check-double me-2"></i>{{ __('notifications.mark_all_read') }}
                </button>
                <button class="btn btn-gradient-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#sendNotificationModal">
                    <i class="fas fa-paper-plane me-2"></i>{{ __('notifications.send_notification') }}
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('notifications.total_notifications') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($totalNotifications ?? count($notifications ?? [])) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-bell fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-red">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('notifications.unread_notifications') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($unreadNotifications ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-envelope fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('notifications.read_notifications') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($readNotifications ?? 0) }}</h3>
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('notifications.this_week') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($thisWeekNotifications ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-calendar-week fa-2x text-white-50"></i>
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
                           placeholder="{{ __('notifications.search_notifications') }}...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="typeFilter">
                    <option value="all">{{ __('notifications.all_types') }}</option>
                    <option value="info">{{ __('notifications.info') }}</option>
                    <option value="warning">{{ __('notifications.warning') }}</option>
                    <option value="success">{{ __('notifications.success') }}</option>
                    <option value="alert">{{ __('notifications.alert') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="statusFilter">
                    <option value="all">{{ __('notifications.all_status') }}</option>
                    <option value="read">{{ __('notifications.read') }}</option>
                    <option value="unread">{{ __('notifications.unread') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary rounded-pill w-100" id="exportNotifications">
                        <i class="fas fa-download me-1"></i> {{ __('notifications.export') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notifications Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list me-2 text-primary"></i>{{ __('notifications.notifications_list') }}
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ count($notifications ?? []) }} {{ __('notifications.total') }}
                </span>
                <button class="btn btn-sm btn-link text-decoration-none" id="refreshTable">
                    <i class="fas fa-rotate-right"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="notificationsTable">
                <thead class="bg-light">
                    <tr class="text-muted">
                        <th class="ps-4" style="width: 60px">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>{{ __('notifications.id') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="id"></i></th>
                        <th>{{ __('notifications.user') }}</th>
                        <th>{{ __('notifications.title') }}</th>
                        <th>{{ __('notifications.message') }}</th>
                        <th>{{ __('notifications.type') }}</th>
                        <th>{{ __('notifications.status') }}</th>
                        <th>{{ __('notifications.date') }}</th>
                        <th class="text-center pe-4">{{ __('notifications.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications ?? [] as $notification)
                    <tr class="notification-row @if(!$notification->is_read) unread-notification @endif" 
                        data-status="{{ $notification->is_read ? 'read' : 'unread' }}" 
                        data-type="{{ $notification->type ?? 'info' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input notification-checkbox" data-id="{{ $notification->id }}">
                        </td>
                        <td class="fw-semibold text-primary">#{{ $notification->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($notification->user->name ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $notification->user->name ?? 'System' }}</div>
                                    <small class="text-muted">{{ $notification->user->email ?? 'system@rideapp.com' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $notification->title }}</div>
                            @if(!$notification->is_read)
                                <span class="badge bg-danger rounded-pill mt-1">{{ __('notifications.new') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="message-preview">
                                {{ Str::limit($notification->message ?? 'N/A', 60) }}
                                @if(strlen($notification->message ?? '') > 60)
                                    <button class="btn btn-link btn-sm p-0 ms-1 view-full-message" 
                                            data-message="{{ $notification->message }}"
                                            title="{{ __('notifications.view_full') }}">
                                        {{ __('notifications.read_more') }}
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td>
                            @php
                                $typeConfig = [
                                    'info' => ['class' => 'bg-info', 'icon' => 'fa-info-circle', 'text' => __('notifications.info')],
                                    'warning' => ['class' => 'bg-warning', 'icon' => 'fa-exclamation-triangle', 'text' => __('notifications.warning')],
                                    'success' => ['class' => 'bg-success', 'icon' => 'fa-check-circle', 'text' => __('notifications.success')],
                                    'alert' => ['class' => 'bg-danger', 'icon' => 'fa-bell', 'text' => __('notifications.alert')],
                                ];
                                $config = $typeConfig[$notification->type ?? 'info'] ?? $typeConfig['info'];
                            @endphp
                            <span class="badge {{ $config['class'] }} bg-opacity-10 text-{{ $config['class'] == 'bg-warning' ? 'warning' : ($config['class'] == 'bg-info' ? 'info' : ($config['class'] == 'bg-success' ? 'success' : 'danger')) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $config['icon'] }} me-1"></i> {{ $config['text'] }}
                            </span>
                        </td>
                        <td>
                            @if($notification->is_read)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                    <i class="fas fa-check-circle me-1"></i> {{ __('notifications.read') }}
                                </span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">
                                    <i class="fas fa-envelope me-1"></i> {{ __('notifications.unread') }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="small">
                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                {{ $notification->created_at ? $notification->created_at->format('M d, Y') : 'N/A' }}
                            </div>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $notification->created_at ? $notification->created_at->format('h:i A') : '' }}
                            </small>
                        </td>
                        <td class="text-center pe-4">
                            <div class="btn-group" role="group">
                                @if(!$notification->is_read)
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill me-1 px-3 mark-read" 
                                        data-id="{{ $notification->id }}"
                                        title="{{ __('notifications.mark_as_read') }}">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 delete-notification"
                                        data-id="{{ $notification->id }}"
                                        title="{{ __('notifications.delete') }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">{{ __('notifications.no_notifications_found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if(isset($notifications) && method_exists($notifications, 'links'))
    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
        {{ $notifications->links() }}
    </div>
    @endif
</div>

<!-- Send Notification Modal -->
<div class="modal fade" id="sendNotificationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-paper-plane me-2"></i>{{ __('notifications.send_new_notification') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="sendNotificationForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('notifications.recipient') }}</label>
                            <select class="form-select rounded-3" name="recipient" required>
                                <option value="all">{{ __('notifications.all_users') }}</option>
                                <option value="users">{{ __('notifications.all_users_only') }}</option>
                                <option value="drivers">{{ __('notifications.all_drivers') }}</option>
                                <option value="specific">{{ __('notifications.specific_user') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('notifications.notification_type') }}</label>
                            <select class="form-select rounded-3" name="type" required>
                                <option value="info">{{ __('notifications.info') }}</option>
                                <option value="warning">{{ __('notifications.warning') }}</option>
                                <option value="success">{{ __('notifications.success') }}</option>
                                <option value="alert">{{ __('notifications.alert') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('notifications.title') }}</label>
                            <input type="text" class="form-control rounded-3" name="title" 
                                   placeholder="{{ __('notifications.enter_title') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('notifications.message') }}</label>
                            <textarea class="form-control rounded-3" name="message" rows="5" 
                                      placeholder="{{ __('notifications.enter_message') }}" required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="send_email" id="sendEmail">
                                <label class="form-check-label" for="sendEmail">
                                    {{ __('notifications.send_email_copy') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gradient-primary rounded-pill px-4">
                        <i class="fas fa-paper-plane me-2"></i>{{ __('notifications.send') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Full Message Modal -->
<div class="modal fade" id="viewMessageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-envelope-open-text text-primary me-2"></i>{{ __('notifications.full_message') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="fullMessageContent"></div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.close') }}
                </button>
            </div>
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
                    <span id="selectedCount">0</span> {{ __('notifications.notifications_selected') }}
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-sm btn-success rounded-pill bulk-mark-read">
                        <i class="fas fa-check-double me-1"></i> {{ __('notifications.mark_selected_read') }}
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill bulk-delete">
                        <i class="fas fa-trash me-1"></i> {{ __('notifications.delete_selected') }}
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
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    
    .unread-notification {
        background-color: rgba(102, 126, 234, 0.02);
        border-left: 3px solid #667eea;
    }
    
    .unread-notification td:first-child {
        border-left: none;
    }
    
    .message-preview {
        max-width: 250px;
    }
    
    .view-full-message {
        font-size: 0.75rem;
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
    
    .notification-row {
        transition: all 0.2s ease;
    }
    
    .notification-row:hover {
        background-color: #f9fafb;
    }
    
    @media (max-width: 768px) {
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .stat-card-mini h3 {
            font-size: 1.25rem;
        }
        
        .message-preview {
            max-width: 150px;
        }
    }
</style>

<script>
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const notificationCheckboxes = document.querySelectorAll('.notification-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.notification-checkbox:checked');
        const count = checked.length;
        selectedCountSpan.textContent = count;
        bulkActions.style.display = count > 0 ? 'block' : 'none';
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            notificationCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    notificationCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    document.getElementById('closeBulkActions')?.addEventListener('click', () => {
        bulkActions.style.display = 'none';
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        notificationCheckboxes.forEach(cb => cb.checked = false);
    });
    
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#notificationsTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        const status = this.value;
        const rows = document.querySelectorAll('#notificationsTable tbody tr');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === status ? '' : 'none';
            }
        });
    });
    
    // Type filter
    document.getElementById('typeFilter')?.addEventListener('change', function() {
        const type = this.value;
        const rows = document.querySelectorAll('#notificationsTable tbody tr');
        
        rows.forEach(row => {
            if (type === 'all') {
                row.style.display = '';
            } else {
                const rowType = row.getAttribute('data-type');
                row.style.display = rowType === type ? '' : 'none';
            }
        });
    });
    
    // Mark as read
    document.querySelectorAll('.mark-read').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            // Add your mark as read logic here
            alert('{{ __("notifications.marked_as_read") }}');
            location.reload();
        });
    });
    
    // Delete notification
    document.querySelectorAll('.delete-notification').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('{{ __("notifications.delete_confirm") }}')) {
                // Add your delete logic here
                alert('{{ __("notifications.notification_deleted") }}');
                location.reload();
            }
        });
    });
    
    // View full message
    document.querySelectorAll('.view-full-message').forEach(btn => {
        btn.addEventListener('click', function() {
            const message = this.dataset.message;
            document.getElementById('fullMessageContent').innerHTML = `
                <div class="p-3 bg-light rounded-3">
                    ${message}
                </div>
            `;
            new bootstrap.Modal(document.getElementById('viewMessageModal')).show();
        });
    });
    
    // Mark all as read
    document.getElementById('markAllRead')?.addEventListener('click', () => {
        if(confirm('{{ __("notifications.mark_all_read_confirm") }}')) {
            // Add your mark all as read logic here
            alert('{{ __("notifications.all_marked_read") }}');
            location.reload();
        }
    });
    
    // Bulk actions
    document.querySelectorAll('.bulk-mark-read, .bulk-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.classList.contains('bulk-mark-read') ? 'marked as read' : 'deleted';
            alert(`{{ __("notifications.bulk_action") }}: ${action}`);
        });
    });
    
    // Export functionality
    document.getElementById('exportNotifications')?.addEventListener('click', () => {
        alert('{{ __("notifications.export_preparing") }}');
    });
    
    // Refresh button
    document.getElementById('refreshTable')?.addEventListener('click', () => {
        location.reload();
    });
    
    // Send notification form submission
    document.getElementById('sendNotificationForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('{{ __("notifications.notification_sent") }}');
        bootstrap.Modal.getInstance(document.getElementById('sendNotificationModal')).hide();
        location.reload();
    });
</script>
@endsection