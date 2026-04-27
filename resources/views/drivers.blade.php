@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-taxi me-2"></i>
                    <span>{{ __('drivers.drivers_management') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-id-card me-1"></i>{{ __('drivers.drivers') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="#" class="btn btn-gradient-primary rounded-pill px-4 shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i>{{ __('drivers.add_new_driver') }}
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-purple">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('drivers.total_drivers') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($totalDrivers ?? count($drivers ?? [])) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-users fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('drivers.available_drivers') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($availableDrivers ?? 0) }}</h3>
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('drivers.online_now') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($onlineDrivers ?? 0) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-circle fa-2x text-white-50" style="font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('drivers.total_earnings') }}</p>
                    <h3 class="text-white fw-bold mb-0">${{ number_format($totalEarnings ?? 0, 2) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-dollar-sign fa-2x text-white-50"></i>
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
                           placeholder="{{ __('drivers.search_drivers') }}...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="statusFilter">
                    <option value="all">{{ __('drivers.all_status') }}</option>
                    <option value="available">{{ __('drivers.available') }}</option>
                    <option value="busy">{{ __('drivers.busy') }}</option>
                    <option value="offline">{{ __('drivers.offline') }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="d-flex gap-2 justify-content-md-end">
                    <button class="btn btn-outline-secondary rounded-pill" id="exportDrivers">
                        <i class="fas fa-download me-1"></i> {{ __('drivers.export') }}
                    </button>
                    <button class="btn btn-outline-primary rounded-pill" id="notifyAllBtn">
                        <i class="fas fa-bell me-1"></i> {{ __('drivers.notify_all') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Drivers Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list-check me-2 text-primary"></i>{{ __('drivers.drivers_list') }}
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ count($drivers ?? []) }} {{ __('drivers.records') }}
                </span>
                <button class="btn btn-sm btn-link text-decoration-none" id="refreshTable">
                    <i class="fas fa-rotate-right"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="driversTable">
                <thead class="bg-light">
                    <tr class="text-muted">
                        <th class="ps-4" style="width: 60px">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>{{ __('drivers.id') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="id"></i></th>
                        <th>{{ __('drivers.driver') }}</th>
                        <th>{{ __('drivers.vehicle') }}</th>
                        <th>{{ __('drivers.rating') }}</th>
                        <th>{{ __('drivers.rides') }}</th>
                        <th>{{ __('drivers.earnings') }}</th>
                        <th>{{ __('drivers.status') }}</th>
                        <th class="text-center pe-4">{{ __('drivers.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers ?? [] as $driver)
                    <tr class="driver-row" data-status="{{ $driver->status ?? 'offline' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input driver-checkbox" data-id="{{ $driver->id }}">
                        </td>
                        <td class="fw-semibold text-primary">#{{ $driver->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($driver->user->name ?? 'D', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $driver->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-envelope me-1"></i>{{ $driver->user->email ?? 'No email' }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="vehicle-info">
                                <div class="fw-semibold">{{ $driver->vehicle_model ?? 'N/A' }}</div>
                                <small class="text-muted">
                                    <i class="fas fa-car me-1"></i>{{ $driver->vehicle_number ?? 'No plate' }}
                                </small>
                                <div class="vehicle-color mt-1">
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-palette me-1"></i>{{ $driver->vehicle_color ?? 'Unknown' }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="rating-stars">
                                @php $rating = $driver->rating ?? 4.5; @endphp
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
                            <small class="text-muted d-block">{{ $driver->total_reviews ?? 0 }} {{ __('drivers.reviews') }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                                <i class="fas fa-road me-1"></i> {{ number_format($driver->total_rides ?? 0) }}
                            </span>
                        </td>
                        <td class="fw-bold text-success">
                            ${{ number_format($driver->total_earnings ?? 0, 2) }}
                        </td>
                        <td>
                            @php
                                $statusConfig = [
                                    'available' => ['class' => 'bg-success', 'icon' => 'fa-circle-check', 'text' => __('drivers.available')],
                                    'busy' => ['class' => 'bg-warning', 'icon' => 'fa-spinner fa-pulse', 'text' => __('drivers.busy')],
                                    'offline' => ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'text' => __('drivers.offline')],
                                ];
                                $config = $statusConfig[$driver->status ?? 'offline'] ?? $statusConfig['offline'];
                            @endphp
                            <span class="badge {{ $config['class'] }} bg-opacity-10 text-{{ str_replace('bg-', '', $config['class']) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $config['icon'] }} me-1"></i> {{ $config['text'] }}
                            </span>
                        </td>
                        <td class="text-center pe-4">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill me-1 px-3 view-driver" 
                                        data-id="{{ $driver->id }}"
                                        data-name="{{ $driver->user->name ?? 'N/A' }}"
                                        data-email="{{ $driver->user->email ?? '' }}"
                                        data-phone="{{ $driver->user->phone ?? 'N/A' }}"
                                        data-vehicle="{{ $driver->vehicle_model }}"
                                        data-plate="{{ $driver->vehicle_number }}"
                                        data-rating="{{ $driver->rating ?? 4.5 }}"
                                        data-status="{{ $driver->status }}"
                                        data-earnings="{{ $driver->total_earnings ?? 0 }}"
                                        data-rides="{{ $driver->total_rides ?? 0 }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewDriverModal"
                                        title="{{ __('drivers.view_details') }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill me-1 px-3 edit-driver"
                                        data-id="{{ $driver->id }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editDriverModal"
                                        title="{{ __('drivers.edit') }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 delete-driver"
                                        data-id="{{ $driver->id }}"
                                        title="{{ __('drivers.delete') }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-taxi fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">{{ __('drivers.no_drivers_found') }}</p>
                            <a href="#" class="btn btn-sm btn-primary mt-3 rounded-pill">
                                <i class="fas fa-plus me-1"></i>{{ __('drivers.add_first_driver') }}
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if(isset($drivers) && method_exists($drivers, 'links'))
    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
        {{ $drivers->links() }}
    </div>
    @endif
</div>

<!-- View Driver Modal -->
<div class="modal fade" id="viewDriverModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-id-card me-2"></i>{{ __('drivers.driver_details') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="driver-details">
                    <!-- Dynamic content will be inserted here -->
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Driver Modal -->
<div class="modal fade" id="editDriverModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-edit text-warning me-2"></i>{{ __('drivers.edit_driver') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editDriverForm">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <input type="hidden" name="driver_id" id="editDriverId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('drivers.vehicle_model') }}</label>
                            <input type="text" class="form-control rounded-3" name="vehicle_model" id="editVehicleModel">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('drivers.vehicle_number') }}</label>
                            <input type="text" class="form-control rounded-3" name="vehicle_number" id="editVehicleNumber">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('drivers.vehicle_color') }}</label>
                            <input type="text" class="form-control rounded-3" name="vehicle_color" id="editVehicleColor">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('drivers.status') }}</label>
                            <select class="form-select rounded-3" name="status" id="editStatus">
                                <option value="available">{{ __('drivers.available') }}</option>
                                <option value="busy">{{ __('drivers.busy') }}</option>
                                <option value="offline">{{ __('drivers.offline') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('drivers.documents') }}</label>
                            <input type="file" class="form-control rounded-3" name="documents" accept="image/*,application/pdf">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gradient-primary rounded-pill px-4">
                        <i class="fas fa-save me-2"></i>{{ __('drivers.update_driver') }}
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
                    <span id="selectedCount">0</span> {{ __('drivers.drivers_selected') }}
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-sm btn-success rounded-pill bulk-available">
                        <i class="fas fa-check me-1"></i> {{ __('drivers.mark_available') }}
                    </button>
                    <button class="btn btn-sm btn-warning rounded-pill bulk-busy">
                        <i class="fas fa-spinner me-1"></i> {{ __('drivers.mark_busy') }}
                    </button>
                    <button class="btn btn-sm btn-secondary rounded-pill bulk-offline">
                        <i class="fas fa-power-off me-1"></i> {{ __('drivers.mark_offline') }}
                    </button>
                    <button class="btn btn-sm btn-info rounded-pill bulk-message">
                        <i class="fas fa-envelope me-1"></i> {{ __('drivers.send_message') }}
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
    
    .bg-gradient-purple {
        background: linear-gradient(135deg, #5b247a 0%, #1bceda 100%);
    }
    
    .bg-gradient-green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    
    .bg-gradient-orange {
        background: linear-gradient(135deg, #f12711 0%, #f5af19 100%);
    }
    
    .bg-gradient-blue {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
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
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 18px;
    }
    
    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }
    
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
    
    .rating-stars {
        white-space: nowrap;
    }
    
    .vehicle-color {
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
    
    .driver-row {
        transition: all 0.2s ease;
    }
    
    .driver-row:hover {
        background-color: #f9fafb;
    }
    
    @media (max-width: 768px) {
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .stat-card-mini h3 {
            font-size: 1.25rem;
        }
        
        .avatar-circle {
            width: 35px;
            height: 35px;
            font-size: 14px;
        }
    }
</style>

<script>
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const driverCheckboxes = document.querySelectorAll('.driver-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.driver-checkbox:checked');
        const count = checked.length;
        selectedCountSpan.textContent = count;
        bulkActions.style.display = count > 0 ? 'block' : 'none';
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            driverCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    driverCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    document.getElementById('closeBulkActions')?.addEventListener('click', () => {
        bulkActions.style.display = 'none';
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        driverCheckboxes.forEach(cb => cb.checked = false);
    });
    
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#driversTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        const status = this.value;
        const rows = document.querySelectorAll('#driversTable tbody tr');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === status ? '' : 'none';
            }
        });
    });
    
    // View driver details
    document.querySelectorAll('.view-driver').forEach(btn => {
        btn.addEventListener('click', function() {
            const details = {
                id: this.dataset.id,
                name: this.dataset.name,
                email: this.dataset.email,
                phone: this.dataset.phone,
                vehicle: this.dataset.vehicle,
                plate: this.dataset.plate,
                rating: this.dataset.rating,
                status: this.dataset.status,
                earnings: this.dataset.earnings,
                rides: this.dataset.rides
            };
            
            const modalBody = document.querySelector('#viewDriverModal .driver-details');
            modalBody.innerHTML = `
                <div class="text-center mb-4">
                    <div class="avatar-circle mx-auto" style="width: 80px; height: 80px; font-size: 32px;">
                        ${details.name.charAt(0).toUpperCase()}
                    </div>
                    <h4 class="mt-3 mb-1">${details.name}</h4>
                    <p class="text-muted small">${details.email}</p>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('drivers.phone') }}</label>
                            <div class="fw-semibold">${details.phone}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('drivers.vehicle_info') }}</label>
                            <div class="fw-semibold">${details.vehicle} (${details.plate})</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('drivers.rating') }}</label>
                            <div class="fw-semibold text-warning">${details.rating} / 5</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('drivers.status') }}</label>
                            <div class="fw-semibold text-capitalize">${details.status}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('drivers.total_earnings') }}</label>
                            <div class="fw-semibold text-success">$${parseFloat(details.earnings).toLocaleString()}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('drivers.completed_rides') }}</label>
                            <div class="fw-semibold">${details.rides}</div>
                        </div>
                    </div>
                </div>
            `;
        });
    });
    
    // Edit driver
    document.querySelectorAll('.edit-driver').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editDriverId').value = this.dataset.id;
            // Pre-populate form fields with driver data
            // Add your logic here
        });
    });
    
    // Delete driver
    document.querySelectorAll('.delete-driver').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('{{ __("drivers.delete_confirm") }}')) {
                // Add your delete logic here
                alert('{{ __("drivers.driver_deleted") }}');
                location.reload();
            }
        });
    });
    
    // Bulk actions
    document.querySelectorAll('.bulk-available, .bulk-busy, .bulk-offline, .bulk-message').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.classList.contains('bulk-available') ? 'available' :
                          this.classList.contains('bulk-busy') ? 'busy' :
                          this.classList.contains('bulk-offline') ? 'offline' : 'message';
            alert(`{{ __("drivers.bulk_action") }}: ${action}`);
        });
    });
    
    // Export functionality
    document.getElementById('exportDrivers')?.addEventListener('click', () => {
        alert('{{ __("drivers.export_preparing") }}');
    });
    
    // Notify all drivers
    document.getElementById('notifyAllBtn')?.addEventListener('click', () => {
        alert('{{ __("drivers.notification_sent") }}');
    });
    
    // Refresh button
    document.getElementById('refreshTable')?.addEventListener('click', () => {
        location.reload();
    });
    
    // Edit form submission
    document.getElementById('editDriverForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('{{ __("drivers.driver_updated") }}');
        bootstrap.Modal.getInstance(document.getElementById('editDriverModal')).hide();
        location.reload();
    });
</script>
@endsection