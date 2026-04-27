@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-car-side me-2"></i>
                    <span>{{ __('rides.rides_management') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-taxi me-1"></i>{{ __('rides.rides') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary rounded-pill px-4" id="exportRides">
                    <i class="fas fa-download me-2"></i>{{ __('rides.export_rides') }}
                </button>
                <button class="btn btn-gradient-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter me-2"></i>{{ __('rides.filter') }}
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('rides.total_rides') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($totalRides ?? count($rides ?? [])) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-chart-line fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('rides.completed_rides') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($completedRides ?? 0) }}</h3>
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('rides.total_fare') }}</p>
                    <h3 class="text-white fw-bold mb-0">${{ number_format($totalFare ?? 0, 2) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-dollar-sign fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-purple">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('rides.active_rides') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($activeRides ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-spinner fa-2x text-white-50"></i>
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
                           placeholder="{{ __('rides.search_rides') }}...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="statusFilter">
                    <option value="all">{{ __('rides.all_status') }}</option>
                    <option value="pending">{{ __('rides.pending') }}</option>
                    <option value="in_progress">{{ __('rides.in_progress') }}</option>
                    <option value="completed">{{ __('rides.completed') }}</option>
                    <option value="cancelled">{{ __('rides.cancelled') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="dateFilter">
                    <option value="today">{{ __('rides.today') }}</option>
                    <option value="week">{{ __('rides.this_week') }}</option>
                    <option value="month">{{ __('rides.this_month') }}</option>
                    <option value="year">{{ __('rides.this_year') }}</option>
                    <option value="all">{{ __('rides.all_time') }}</option>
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

<!-- Rides Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list-check me-2 text-primary"></i>{{ __('rides.rides_list') }}
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ count($rides ?? []) }} {{ __('rides.records') }}
                </span>
                <button class="btn btn-sm btn-link text-decoration-none" id="refreshTable">
                    <i class="fas fa-rotate-right"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="ridesTable">
                <thead class="bg-light">
                    <tr class="text-muted">
                        <th class="ps-4" style="width: 60px">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>{{ __('rides.id') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="id"></i></th>
                        <th>{{ __('rides.user') }}</th>
                        <th>{{ __('rides.driver') }}</th>
                        <th>{{ __('rides.pickup') }}</th>
                        <th>{{ __('rides.dropoff') }}</th>
                        <th>{{ __('rides.fare') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="fare"></i></th>
                        <th>{{ __('rides.status') }}</th>
                        <th>{{ __('rides.date') }}</th>
                        <th class="text-center pe-4">{{ __('rides.actions') }}</th>
                    <tr>
                </thead>
                <tbody>
                    @forelse($rides ?? [] as $ride)
                    <tr class="ride-row" data-status="{{ $ride->status ?? 'pending' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input ride-checkbox" data-id="{{ $ride->id }}">
                        </td>
                        <td class="fw-semibold text-primary">#{{ $ride->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($ride->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $ride->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $ride->user->phone ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle-driver">
                                    {{ strtoupper(substr($ride->driver->user->name ?? 'D', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $ride->driver->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $ride->driver->vehicle_model ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="location-cell">
                                <i class="fas fa-circle text-success me-1" style="font-size: 8px;"></i>
                                <span>{{ Str::limit($ride->pickup_location ?? 'N/A', 25) }}</span>
                                @if(strlen($ride->pickup_location ?? '') > 25)
                                    <button class="btn btn-link btn-sm p-0 ms-1 view-location" 
                                            data-location="{{ $ride->pickup_location }}"
                                            data-type="pickup"
                                            title="{{ __('rides.view_full') }}">
                                        <i class="fas fa-eye fa-xs"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="location-cell">
                                <i class="fas fa-square text-danger me-1" style="font-size: 8px;"></i>
                                <span>{{ Str::limit($ride->dropoff_location ?? 'N/A', 25) }}</span>
                                @if(strlen($ride->dropoff_location ?? '') > 25)
                                    <button class="btn btn-link btn-sm p-0 ms-1 view-location" 
                                            data-location="{{ $ride->dropoff_location }}"
                                            data-type="dropoff"
                                            title="{{ __('rides.view_full') }}">
                                        <i class="fas fa-eye fa-xs"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td class="fw-bold text-success">${{ number_format($ride->fare ?? 0, 2) }}</td>
                        <td>
                            @php
                                $statusConfig = [
                                    'pending' => ['class' => 'bg-warning', 'icon' => 'fa-clock', 'text' => __('rides.pending')],
                                    'in_progress' => ['class' => 'bg-info', 'icon' => 'fa-spinner fa-pulse', 'text' => __('rides.in_progress')],
                                    'completed' => ['class' => 'bg-success', 'icon' => 'fa-check-circle', 'text' => __('rides.completed')],
                                    'cancelled' => ['class' => 'bg-danger', 'icon' => 'fa-times-circle', 'text' => __('rides.cancelled')],
                                ];
                                $config = $statusConfig[$ride->status ?? 'pending'] ?? $statusConfig['pending'];
                            @endphp
                            <span class="badge {{ $config['class'] }} bg-opacity-10 text-{{ str_replace('bg-', '', $config['class']) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $config['icon'] }} me-1"></i> {{ $config['text'] }}
                            </span>
                        </td>
                        <td>
                            <div class="small">
                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                {{ $ride->created_at ? $ride->created_at->format('M d, Y') : 'N/A' }}
                            </div>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $ride->created_at ? $ride->created_at->format('h:i A') : '' }}
                            </small>
                        </td>
                        <td class="text-center pe-4">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill me-1 px-3 view-ride" 
                                        data-id="{{ $ride->id }}"
                                        data-user="{{ $ride->user->name ?? 'N/A' }}"
                                        data-user-phone="{{ $ride->user->phone ?? 'N/A' }}"
                                        data-driver="{{ $ride->driver->user->name ?? 'N/A' }}"
                                        data-driver-phone="{{ $ride->driver->user->phone ?? 'N/A' }}"
                                        data-vehicle="{{ $ride->driver->vehicle_model ?? 'N/A' }}"
                                        data-plate="{{ $ride->driver->vehicle_number ?? 'N/A' }}"
                                        data-pickup="{{ $ride->pickup_location }}"
                                        data-dropoff="{{ $ride->dropoff_location }}"
                                        data-fare="{{ $ride->fare }}"
                                        data-status="{{ $ride->status }}"
                                        data-distance="{{ $ride->distance ?? 'N/A' }}"
                                        data-duration="{{ $ride->duration ?? 'N/A' }}"
                                        data-date="{{ $ride->created_at }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewRideModal"
                                        title="{{ __('rides.view_details') }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($ride->status === 'pending')
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill me-1 px-3 assign-driver"
                                        data-id="{{ $ride->id }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#assignDriverModal"
                                        title="{{ __('rides.assign_driver') }}">
                                    <i class="fas fa-user-plus"></i>
                                </button>
                                @endif
                                @if($ride->status === 'in_progress')
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-1 px-3 complete-ride"
                                        data-id="{{ $ride->id }}"
                                        title="{{ __('rides.complete_ride') }}">
                                    <i class="fas fa-check-double"></i>
                                </button>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 track-ride"
                                        data-id="{{ $ride->id }}"
                                        data-lat="{{ $ride->pickup_lat ?? '' }}"
                                        data-lng="{{ $ride->pickup_lng ?? '' }}"
                                        title="{{ __('rides.track_ride') }}">
                                    <i class="fas fa-map-marker-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <i class="fas fa-car-side fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">{{ __('rides.no_rides_found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if(isset($rides) && method_exists($rides, 'links'))
    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
        {{ $rides->links() }}
    </div>
    @endif
</div>

<!-- View Ride Modal -->
<div class="modal fade" id="viewRideModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-info-circle me-2"></i>{{ __('rides.ride_details') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="ride-details">
                    <!-- Dynamic content will be inserted here -->
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.close') }}
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4 print-ride-details">
                    <i class="fas fa-print me-2"></i>{{ __('rides.print_details') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Assign Driver Modal -->
<div class="modal fade" id="assignDriverModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-user-plus text-primary me-2"></i>{{ __('rides.assign_driver_to_ride') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="assignRideId">
                <div class="mb-3">
                    <label class="form-label fw-semibold">{{ __('rides.select_driver') }}</label>
                    <select class="form-select rounded-3" id="driverSelect">
                        <option value="">{{ __('rides.choose_driver') }}</option>
                        <!-- Driver options will be populated dynamically -->
                    </select>
                </div>
                <div class="alert alert-info rounded-3">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ __('rides.assign_driver_info') }}
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                </button>
                <button type="button" class="btn btn-gradient-primary rounded-pill px-4" id="confirmAssign">
                    <i class="fas fa-check me-2"></i>{{ __('rides.assign') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-filter text-primary me-2"></i>{{ __('rides.filter_rides') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('rides.from_date') }}</label>
                        <input type="date" class="form-control rounded-3" id="filterFromDate">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('rides.to_date') }}</label>
                        <input type="date" class="form-control rounded-3" id="filterToDate">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('rides.min_fare') }}</label>
                        <input type="number" class="form-control rounded-3" id="minFare" placeholder="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('rides.max_fare') }}</label>
                        <input type="number" class="form-control rounded-3" id="maxFare" placeholder="1000" step="0.01">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4" id="applyFilters">
                    <i class="fas fa-check me-2"></i>{{ __('rides.apply_filters') }}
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
                    <span id="selectedCount">0</span> {{ __('rides.rides_selected') }}
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-sm btn-success rounded-pill bulk-complete">
                        <i class="fas fa-check-double me-1"></i> {{ __('rides.complete_selected') }}
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill bulk-cancel">
                        <i class="fas fa-times-circle me-1"></i> {{ __('rides.cancel_selected') }}
                    </button>
                    <button class="btn btn-sm btn-info rounded-pill bulk-export">
                        <i class="fas fa-download me-1"></i> {{ __('rides.export_selected') }}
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
    
    .bg-gradient-green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    
    .bg-gradient-orange {
        background: linear-gradient(135deg, #f12711 0%, #f5af19 100%);
    }
    
    .bg-gradient-purple {
        background: linear-gradient(135deg, #5b247a 0%, #1bceda 100%);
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
    
    .avatar-circle, .avatar-circle-driver {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
    }
    
    .avatar-circle {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }
    
    .avatar-circle-driver {
        background: linear-gradient(135deg, #11998e, #38ef7d);
    }
    
    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }
    
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
    
    .location-cell {
        font-size: 0.9rem;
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
    
    .ride-row {
        transition: all 0.2s ease;
    }
    
    .ride-row:hover {
        background-color: #f9fafb;
    }
    
    @media (max-width: 768px) {
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .stat-card-mini h3 {
            font-size: 1.25rem;
        }
        
        .avatar-circle, .avatar-circle-driver {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }
    }
</style>

<script>
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const rideCheckboxes = document.querySelectorAll('.ride-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.ride-checkbox:checked');
        const count = checked.length;
        selectedCountSpan.textContent = count;
        bulkActions.style.display = count > 0 ? 'block' : 'none';
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            rideCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    rideCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    document.getElementById('closeBulkActions')?.addEventListener('click', () => {
        bulkActions.style.display = 'none';
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        rideCheckboxes.forEach(cb => cb.checked = false);
    });
    
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#ridesTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        const status = this.value;
        const rows = document.querySelectorAll('#ridesTable tbody tr');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === status ? '' : 'none';
            }
        });
    });
    
    // Date filter
    document.getElementById('dateFilter')?.addEventListener('change', function() {
        const filter = this.value;
        // Add date filtering logic here
        alert(`{{ __("rides.filter_applied") }}: ${filter}`);
    });
    
    // View ride details
    document.querySelectorAll('.view-ride').forEach(btn => {
        btn.addEventListener('click', function() {
            const details = {
                id: this.dataset.id,
                user: this.dataset.user,
                userPhone: this.dataset.userPhone,
                driver: this.dataset.driver,
                driverPhone: this.dataset.driverPhone,
                vehicle: this.dataset.vehicle,
                plate: this.dataset.plate,
                pickup: this.dataset.pickup,
                dropoff: this.dataset.dropoff,
                fare: this.dataset.fare,
                status: this.dataset.status,
                distance: this.dataset.distance,
                duration: this.dataset.duration,
                date: this.dataset.date
            };
            
            const statusClass = details.status === 'completed' ? 'success' : 
                              (details.status === 'pending' ? 'warning' : 
                              (details.status === 'in_progress' ? 'info' : 'danger'));
            
            const modalBody = document.querySelector('#viewRideModal .ride-details');
            modalBody.innerHTML = `
                <div class="text-center mb-4">
                    <div class="ride-icon mb-3">
                        <i class="fas fa-car-side fa-3x text-primary"></i>
                    </div>
                    <h3 class="text-primary fw-bold">#${details.id}</h3>
                    <span class="badge bg-${statusClass} bg-opacity-10 text-${statusClass} rounded-pill px-3 py-2">
                        ${details.status}
                    </span>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="fas fa-user me-1"></i> {{ __('rides.user') }}</label>
                            <div class="fw-semibold">${details.user}</div>
                            <small class="text-muted">${details.userPhone}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="fas fa-id-card me-1"></i> {{ __('rides.driver') }}</label>
                            <div class="fw-semibold">${details.driver || '{{ __("rides.not_assigned") }}'}</div>
                            <small class="text-muted">${details.driverPhone || ''}</small>
                            ${details.vehicle ? `<small class="text-muted d-block">${details.vehicle} (${details.plate})</small>` : ''}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="fas fa-map-marker-alt text-success me-1"></i> {{ __('rides.pickup_location') }}</label>
                            <div class="fw-semibold">${details.pickup}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="fas fa-map-marker-alt text-danger me-1"></i> {{ __('rides.dropoff_location') }}</label>
                            <div class="fw-semibold">${details.dropoff}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-light rounded-3 p-3 text-center">
                            <label class="text-muted small">{{ __('rides.fare') }}</label>
                            <div class="fw-bold text-success fs-4">$${parseFloat(details.fare).toFixed(2)}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-light rounded-3 p-3 text-center">
                            <label class="text-muted small">{{ __('rides.distance') }}</label>
                            <div class="fw-bold fs-4">${details.distance} km</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-light rounded-3 p-3 text-center">
                            <label class="text-muted small">{{ __('rides.duration') }}</label>
                            <div class="fw-bold fs-4">${details.duration} min</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small"><i class="far fa-calendar-alt me-1"></i> {{ __('rides.date') }}</label>
                            <div class="fw-semibold">${new Date(details.date).toLocaleString()}</div>
                        </div>
                    </div>
                </div>
            `;
        });
    });
    
    // Complete ride
    document.querySelectorAll('.complete-ride').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('{{ __("rides.complete_ride_confirm") }}')) {
                alert('{{ __("rides.ride_completed") }}');
                location.reload();
            }
        });
    });
    
    // Assign driver
    document.querySelectorAll('.assign-driver').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('assignRideId').value = this.dataset.id;
        });
    });
    
    document.getElementById('confirmAssign')?.addEventListener('click', () => {
        const driverId = document.getElementById('driverSelect').value;
        if (!driverId) {
            alert('{{ __("rides.select_driver_warning") }}');
            return;
        }
        alert('{{ __("rides.driver_assigned") }}');
        bootstrap.Modal.getInstance(document.getElementById('assignDriverModal')).hide();
        location.reload();
    });
    
    // Track ride
    document.querySelectorAll('.track-ride').forEach(btn => {
        btn.addEventListener('click', function() {
            const lat = this.dataset.lat;
            const lng = this.dataset.lng;
            if (lat && lng) {
                window.open(`https://www.google.com/maps?q=${lat},${lng}`, '_blank');
            } else {
                alert('{{ __("rides.location_not_available") }}');
            }
        });
    });
    
    // Apply filters
    document.getElementById('applyFilters')?.addEventListener('click', () => {
        const fromDate = document.getElementById('filterFromDate').value;
        const toDate = document.getElementById('filterToDate').value;
        const minFare = document.getElementById('minFare').value;
        const maxFare = document.getElementById('maxFare').value;
        
        alert(`{{ __("rides.filters_applied") }}\n{{ __("rides.date_range") }}: ${fromDate || 'Any'} - ${toDate || 'Any'}\n{{ __("rides.fare_range") }}: $${minFare || 0} - $${maxFare || '∞'}`);
        bootstrap.Modal.getInstance(document.getElementById('filterModal')).hide();
    });
    
    // Bulk actions
    document.querySelectorAll('.bulk-complete, .bulk-cancel, .bulk-export').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.classList.contains('bulk-complete') ? 'completed' :
                          this.classList.contains('bulk-cancel') ? 'cancelled' : 'exported';
            alert(`{{ __("rides.bulk_action") }}: ${action}`);
        });
    });
    
    // Export functionality
    document.getElementById('exportRides')?.addEventListener('click', () => {
        alert('{{ __("rides.export_preparing") }}');
    });
    
    // Refresh button
    document.getElementById('refreshTable')?.addEventListener('click', () => {
        location.reload();
    });
    
    document.getElementById('refreshBtn')?.addEventListener('click', () => {
        location.reload();
    });
    
    // Print ride details
    document.querySelector('.print-ride-details')?.addEventListener('click', () => {
        window.print();
    });
    
    // View full location
    document.querySelectorAll('.view-location').forEach(btn => {
        btn.addEventListener('click', function() {
            const location = this.dataset.location;
            const type = this.dataset.type;
            alert(`${type === 'pickup' ? '{{ __("rides.pickup_location") }}' : '{{ __("rides.dropoff_location") }}'}:\n${location}`);
        });
    });
</script>
@endsection