@extends('layouts.app')

@section('page-content')
<!-- Page Header with Breadcrumb -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-users-gear me-2"></i>
                    <span data-i18n="users_management">{{ __('users.users_management') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-users me-1"></i>{{ __('users.users') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="#" class="btn btn-gradient-primary rounded-pill px-4 shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i>{{ __('users.add_new_user') }}
                </a>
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('users.total_users') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($totalUsers ?? count($users ?? [])) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-user-group fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('users.active_users') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($activeUsers ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-circle-check fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-orange">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('users.new_users_month') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($newUsersThisMonth ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-chart-line fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-purple">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('users.avg_rating') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($avgRating ?? 4.5, 1) }} / 5</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-star fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-lg-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control search-input rounded-pill" 
                           placeholder="{{ __('users.search_users') }}...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="statusFilter">
                    <option value="all">{{ __('users.all_status') }}</option>
                    <option value="active">{{ __('users.active') }}</option>
                    <option value="inactive">{{ __('users.inactive') }}</option>
                    <option value="blocked">{{ __('users.blocked') }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="d-flex gap-2 justify-content-md-end">
                    <button class="btn btn-outline-secondary rounded-pill" id="exportBtn">
                        <i class="fas fa-download me-1"></i> {{ __('users.export') }}
                    </button>
                    <button class="btn btn-outline-primary rounded-pill" id="filterBtn">
                        <i class="fas fa-filter me-1"></i> {{ __('users.filter') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list-check me-2 text-primary"></i>{{ __('users.users_list') }}
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ count($users ?? []) }} {{ __('users.records') }}
                </span>
                <button class="btn btn-sm btn-link text-decoration-none" id="refreshTable">
                    <i class="fas fa-rotate-right"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="usersTable">
                <thead class="bg-light">
                    <tr class="text-muted">
                        <th class="ps-4" style="width: 60px">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>{{ __('users.id') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="id"></i></th>
                        <th>{{ __('users.name') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="name"></i></th>
                        <th>{{ __('users.email') }}</th>
                        <th>{{ __('users.phone') }}</th>
                        <th>{{ __('users.rating') }}</th>
                        <th>{{ __('users.total_rides') }}</th>
                        <th>{{ __('users.status') }}</th>
                        <th class="text-center pe-4">{{ __('users.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users ?? [] as $user)
                    <tr class="user-row" data-status="{{ $user->status ?? 'inactive' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input user-checkbox" data-id="{{ $user->id }}">
                        </td>
                        <td class="fw-semibold">#{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <small class="text-muted">@ {{ $user->username ?? 'user' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <i class="fas fa-envelope me-2 text-muted small"></i>
                            {{ $user->email }}
                        </td>
                        <td>
                            <i class="fas fa-phone me-2 text-muted small"></i>
                            {{ $user->phone ?? '—' }}
                        </td>
                        <td>
                            <div class="rating-stars">
                                @php $rating = $user->rating ?? 4.5; @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($rating))
                                        <i class="fas fa-star text-warning fa-sm"></i>
                                    @elseif($i - $rating <= 0.5)
                                        <i class="fas fa-star-half-alt text-warning fa-sm"></i>
                                    @else
                                        <i class="far fa-star text-warning fa-sm"></i>
                                    @endif
                                @endfor
                                <span class="ms-1 small fw-semibold">{{ number_format($rating, 1) }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                                <i class="fas fa-car me-1"></i> {{ number_format($user->total_rides ?? 0) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $status = $user->status ?? 'inactive';
                                $statusConfig = [
                                    'active' => ['class' => 'bg-success', 'icon' => 'fa-circle-check', 'text' => __('users.active')],
                                    'blocked' => ['class' => 'bg-danger', 'icon' => 'fa-ban', 'text' => __('users.blocked')],
                                    'inactive' => ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'text' => __('users.inactive')],
                                ];
                                $config = $statusConfig[$status] ?? $statusConfig['inactive'];
                            @endphp
                            <span class="badge {{ $config['class'] }} bg-opacity-10 text-{{ str_replace('bg-', '', $config['class']) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $config['icon'] }} me-1"></i> {{ $config['text'] }}
                            </span>
                        </td>
                        <td class="text-center pe-4">
                            <div class="btn-group" role="group">
                                <a href="#" class="btn btn-sm btn-outline-info rounded-pill me-1 px-3" title="{{ __('users.view') }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-warning rounded-pill me-1 px-3" title="{{ __('users.edit') }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-danger rounded-pill px-3" title="{{ __('users.delete') }}" onclick="return confirm('{{ __('users.delete_confirm') }}')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-users-slash fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">{{ __('users.no_users_found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if(isset($users) && method_exists($users, 'links'))
    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
        {{ $users->links() }}
    </div>
    @endif
</div>

<!-- Bulk Actions Bar -->
<div class="fixed-bottom-actions" id="bulkActions" style="display: none;">
    <div class="container">
        <div class="bulk-actions-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <span id="selectedCount">0</span> {{ __('users.users_selected') }}
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-success rounded-pill">
                        <i class="fas fa-check-double me-1"></i> {{ __('users.activate_all') }}
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill">
                        <i class="fas fa-trash me-1"></i> {{ __('users.delete_selected') }}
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
    /* Modern Styles */
    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Stat Cards Mini */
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
    
    .bg-gradient-blue {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }
    
    .bg-gradient-green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    
    .bg-gradient-orange {
        background: linear-gradient(135deg, #f12711 0%, #f5af19 100%);
    }
    
    .bg-gradient-purple {
        background: linear-gradient(135deg, #5b247a 0%, #1bceda 100%);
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
    
    .sort-icon {
        cursor: pointer;
        transition: opacity 0.2s;
    }
    
    .sort-icon:hover {
        opacity: 1 !important;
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
    
    /* Table row animation */
    .user-row {
        transition: all 0.2s ease;
    }
    
    .user-row:hover {
        background-color: #f9fafb;
    }
    
    /* Custom checkbox style */
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .stat-card-mini h3 {
            font-size: 1.25rem;
        }
    }
    
    /* Badge styles */
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
    
    .rating-stars {
        white-space: nowrap;
    }
</style>

<script>
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.user-checkbox:checked');
        const count = checked.length;
        selectedCountSpan.textContent = count;
        bulkActions.style.display = count > 0 ? 'block' : 'none';
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            userCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    userCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    document.getElementById('closeBulkActions')?.addEventListener('click', () => {
        bulkActions.style.display = 'none';
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        userCheckboxes.forEach(cb => cb.checked = false);
    });
    
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#usersTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        const status = this.value;
        const rows = document.querySelectorAll('#usersTable tbody tr');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === status ? '' : 'none';
            }
        });
    });
    
    // Refresh button
    document.getElementById('refreshTable')?.addEventListener('click', () => {
        location.reload();
    });
    
    // Export functionality
    document.getElementById('exportBtn')?.addEventListener('click', () => {
        alert('{{ __("users.export_preparing") }}');
    });
    
    // Sort functionality
    document.querySelectorAll('.sort-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const column = this.getAttribute('data-column');
            sortTable(column);
        });
    });
    
    function sortTable(column) {
        const table = document.getElementById('usersTable');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        const sorted = rows.sort((a, b) => {
            let aVal, bVal;
            
            switch(column) {
                case 'id':
                    aVal = parseInt(a.cells[1]?.textContent.replace('#', '') || 0);
                    bVal = parseInt(b.cells[1]?.textContent.replace('#', '') || 0);
                    break;
                case 'name':
                    aVal = a.cells[2]?.querySelector('.fw-semibold')?.textContent || '';
                    bVal = b.cells[2]?.querySelector('.fw-semibold')?.textContent || '';
                    break;
                default:
                    return 0;
            }
            
            if (typeof aVal === 'number') {
                return aVal - bVal;
            }
            return aVal.localeCompare(bVal);
        });
        
        tbody.append(...sorted);
    }
</script>
@endsection