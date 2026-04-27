@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-comment-dots me-2"></i>
                    <span>{{ __('complaints.complaints_management') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-exclamation-triangle me-1"></i>{{ __('complaints.complaints') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary rounded-pill px-4" id="exportComplaints">
                    <i class="fas fa-download me-2"></i>{{ __('complaints.export_report') }}
                </button>
                <button class="btn btn-gradient-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter me-2"></i>{{ __('complaints.filter') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-red">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('complaints.open_complaints') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($openComplaints ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-envelope-open fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('complaints.in_progress') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($inProgressComplaints ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-spinner fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('complaints.resolved_complaints') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($resolvedComplaints ?? 0) }}</h3>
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('complaints.avg_response_time') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ $avgResponseTime ?? '2.5' }}h</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-clock fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-lg-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control search-input rounded-pill" 
                           placeholder="{{ __('complaints.search_complaints') }}...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="statusFilter">
                    <option value="all">{{ __('complaints.all_status') }}</option>
                    <option value="open">{{ __('complaints.open') }}</option>
                    <option value="in_progress">{{ __('complaints.in_progress_status') }}</option>
                    <option value="resolved">{{ __('complaints.resolved') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="typeFilter">
                    <option value="all">{{ __('complaints.all_types') }}</option>
                    <option value="technical">{{ __('complaints.technical') }}</option>
                    <option value="driver">{{ __('complaints.driver_related') }}</option>
                    <option value="payment">{{ __('complaints.payment') }}</option>
                    <option value="other">{{ __('complaints.other') }}</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Complaints Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list me-2 text-primary"></i>{{ __('complaints.complaints_list') }}
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ count($complaints ?? []) }} {{ __('complaints.total_complaints') }}
                </span>
                <button class="btn btn-sm btn-link text-decoration-none" id="refreshTable">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="complaintsTable">
                <thead class="bg-light">
                    <tr class="text-muted">
                        <th class="ps-4" style="width: 60px">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>{{ __('complaints.id') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="id"></i></th>
                        <th>{{ __('complaints.user') }}</th>
                        <th>{{ __('complaints.type') }}</th>
                        <th>{{ __('complaints.title') }}</th>
                        <th>{{ __('complaints.status') }}</th>
                        <th>{{ __('complaints.date') }}</th>
                        <th class="text-center pe-4">{{ __('complaints.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints ?? [] as $complaint)
                    <tr class="complaint-row" data-status="{{ $complaint->status ?? 'open' }}" data-type="{{ $complaint->type ?? 'other' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input complaint-checkbox" data-id="{{ $complaint->id }}">
                        </td>
                        <td class="fw-semibold text-primary">#{{ $complaint->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($complaint->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $complaint->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $complaint->user->email ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $typeConfig = [
                                    'technical' => ['class' => 'bg-info', 'icon' => 'fa-laptop-code', 'text' => __('complaints.technical')],
                                    'driver' => ['class' => 'bg-warning', 'icon' => 'fa-taxi', 'text' => __('complaints.driver_related')],
                                    'payment' => ['class' => 'bg-danger', 'icon' => 'fa-credit-card', 'text' => __('complaints.payment')],
                                    'other' => ['class' => 'bg-secondary', 'icon' => 'fa-question', 'text' => __('complaints.other')],
                                ];
                                $config = $typeConfig[$complaint->type ?? 'other'] ?? $typeConfig['other'];
                            @endphp
                            <span class="badge {{ $config['class'] }} bg-opacity-10 text-{{ $config['class'] == 'bg-warning' ? 'warning' : ($config['class'] == 'bg-info' ? 'info' : ($config['class'] == 'bg-danger' ? 'danger' : 'secondary')) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $config['icon'] }} me-1"></i> {{ $config['text'] }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ Str::limit($complaint->title ?? 'N/A', 40) }}</div>
                            <small class="text-muted">{{ Str::limit($complaint->description ?? '', 50) }}</small>
                        </td>
                        <td>
                            @php
                                $statusConfig = [
                                    'open' => ['class' => 'bg-danger', 'icon' => 'fa-exclamation-circle', 'text' => __('complaints.open')],
                                    'in_progress' => ['class' => 'bg-info', 'icon' => 'fa-spinner fa-pulse', 'text' => __('complaints.in_progress_status')],
                                    'resolved' => ['class' => 'bg-success', 'icon' => 'fa-check-circle', 'text' => __('complaints.resolved')],
                                ];
                                $statusConf = $statusConfig[$complaint->status ?? 'open'] ?? $statusConfig['open'];
                            @endphp
                            <span class="badge {{ $statusConf['class'] }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusConf['class']) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $statusConf['icon'] }} me-1"></i> {{ $statusConf['text'] }}
                            </span>
                        </td>
                        <td>
                            <div class="small">
                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                {{ $complaint->created_at ? $complaint->created_at->format('M d, Y') : 'N/A' }}
                            </div>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $complaint->created_at ? $complaint->created_at->format('h:i A') : '' }}
                            </small>
                        </td>
                        <td class="text-center pe-4">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill me-1 px-3 view-complaint" 
                                        data-id="{{ $complaint->id }}"
                                        data-title="{{ $complaint->title }}"
                                        data-description="{{ $complaint->description }}"
                                        data-user="{{ $complaint->user->name ?? 'N/A' }}"
                                        data-status="{{ $complaint->status }}"
                                        data-type="{{ $complaint->type }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewComplaintModal"
                                        title="{{ __('complaints.view_details') }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill me-1 px-3 respond-complaint"
                                        data-id="{{ $complaint->id }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#respondModal"
                                        title="{{ __('complaints.respond') }}">
                                    <i class="fas fa-reply"></i>
                                </button>
                                @if($complaint->status != 'resolved')
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 resolve-complaint"
                                        data-id="{{ $complaint->id }}"
                                        title="{{ __('complaints.mark_resolved') }}">
                                    <i class="fas fa-check-double"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">{{ __('complaints.no_complaints_found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if(isset($complaints) && method_exists($complaints, 'links'))
    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
        {{ $complaints->links() }}
    </div>
    @endif
</div>

<!-- View Complaint Modal -->
<div class="modal fade" id="viewComplaintModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-file-alt text-primary me-2"></i>{{ __('complaints.complaint_details') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="complaint-details">
                    <!-- Dynamic content will be inserted here -->
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.close') }}
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4 respond-from-modal">
                    <i class="fas fa-reply me-2"></i>{{ __('complaints.respond') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Respond Modal -->
<div class="modal fade" id="respondModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-reply-all text-success me-2"></i>{{ __('complaints.respond_to_complaint') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="respondForm">
                @csrf
                <div class="modal-body p-4">
                    <input type="hidden" name="complaint_id" id="respondComplaintId">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('complaints.your_response') }}</label>
                        <textarea class="form-control rounded-3" name="response" rows="5" 
                                  placeholder="{{ __('complaints.write_response_here') }}..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('complaints.status_update') }}</label>
                        <select class="form-select rounded-3" name="status">
                            <option value="in_progress">{{ __('complaints.mark_in_progress') }}</option>
                            <option value="resolved">{{ __('complaints.mark_resolved') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gradient-success rounded-pill px-4">
                        <i class="fas fa-paper-plane me-2"></i>{{ __('complaints.send_response') }}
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
                    <span id="selectedCount">0</span> {{ __('complaints.complaints_selected') }}
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-sm btn-success rounded-pill bulk-resolve">
                        <i class="fas fa-check-double me-1"></i> {{ __('complaints.resolve_selected') }}
                    </button>
                    <button class="btn btn-sm btn-info rounded-pill bulk-in-progress">
                        <i class="fas fa-spinner me-1"></i> {{ __('complaints.mark_in_progress_bulk') }}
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
    
    .bg-gradient-red {
        background: linear-gradient(135deg, #f12711 0%, #f5af19 100%);
    }
    
    .bg-gradient-blue {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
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
    
    .complaint-row {
        transition: all 0.2s ease;
    }
    
    .complaint-row:hover {
        background-color: #f9fafb;
    }
    
    @media (max-width: 768px) {
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .stat-card-mini h3 {
            font-size: 1.25rem;
        }
    }
</style>

<script>
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const complaintCheckboxes = document.querySelectorAll('.complaint-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.complaint-checkbox:checked');
        const count = checked.length;
        selectedCountSpan.textContent = count;
        bulkActions.style.display = count > 0 ? 'block' : 'none';
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            complaintCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    complaintCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    document.getElementById('closeBulkActions')?.addEventListener('click', () => {
        bulkActions.style.display = 'none';
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        complaintCheckboxes.forEach(cb => cb.checked = false);
    });
    
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#complaintsTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        const status = this.value;
        const rows = document.querySelectorAll('#complaintsTable tbody tr');
        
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
        const rows = document.querySelectorAll('#complaintsTable tbody tr');
        
        rows.forEach(row => {
            if (type === 'all') {
                row.style.display = '';
            } else {
                const rowType = row.getAttribute('data-type');
                row.style.display = rowType === type ? '' : 'none';
            }
        });
    });
    
    // View complaint details
    document.querySelectorAll('.view-complaint').forEach(btn => {
        btn.addEventListener('click', function() {
            const details = {
                id: this.dataset.id,
                title: this.dataset.title,
                description: this.dataset.description,
                user: this.dataset.user,
                status: this.dataset.status,
                type: this.dataset.type
            };
            
            const modalBody = document.querySelector('#viewComplaintModal .complaint-details');
            modalBody.innerHTML = `
                <div class="mb-3">
                    <label class="fw-bold text-muted small">{{ __('complaints.complaint_id') }}</label>
                    <div class="fs-5 fw-semibold text-primary">#${details.id}</div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted small">{{ __('complaints.user') }}</label>
                    <div class="fs-6">${details.user}</div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted small">{{ __('complaints.type') }}</label>
                    <div class="fs-6">${details.type}</div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted small">{{ __('complaints.title') }}</label>
                    <div class="fs-6 fw-semibold">${details.title}</div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted small">{{ __('complaints.description') }}</label>
                    <div class="fs-6">${details.description || 'No description provided'}</div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted small">{{ __('complaints.status') }}</label>
                    <div class="fs-6">${details.status}</div>
                </div>
            `;
        });
    });
    
    // Respond modal
    document.querySelectorAll('.respond-complaint').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('respondComplaintId').value = this.dataset.id;
        });
    });
    
    // Respond form submission
    document.getElementById('respondForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Add your AJAX submission logic here
        alert('{{ __("complaints.response_sent") }}');
        bootstrap.Modal.getInstance(document.getElementById('respondModal')).hide();
        location.reload();
    });
    
    // Resolve complaint
    document.querySelectorAll('.resolve-complaint').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('{{ __("complaints.resolve_confirm") }}')) {
                // Add your resolve logic here
                alert('{{ __("complaints.complaint_resolved") }}');
                location.reload();
            }
        });
    });
    
    // Export functionality
    document.getElementById('exportComplaints')?.addEventListener('click', () => {
        alert('{{ __("complaints.export_preparing") }}');
    });
    
    // Refresh button
    document.getElementById('refreshTable')?.addEventListener('click', () => {
        location.reload();
    });
</script>
@endsection