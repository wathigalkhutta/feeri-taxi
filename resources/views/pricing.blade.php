@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-tags me-2"></i>
                    <span>{{ __('pricing.pricing_management') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-dollar-sign me-1"></i>{{ __('pricing.pricing') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div>
                <button class="btn btn-gradient-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addCarTypeModal">
                    <i class="fas fa-plus-circle me-2"></i>{{ __('pricing.add_car_type') }}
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('pricing.total_car_types') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($totalCarTypes ?? count($carTypes ?? [])) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-car fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('pricing.active_types') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($activeTypes ?? 0) }}</h3>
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('pricing.avg_base_fare') }}</p>
                    <h3 class="text-white fw-bold mb-0">${{ number_format($avgBaseFare ?? 0, 2) }}</h3>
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('pricing.max_capacity') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ $maxCapacity ?? 0 }} {{ __('pricing.seats') }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-users fa-2x text-white-50"></i>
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
                           placeholder="{{ __('pricing.search_car_types') }}...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="statusFilter">
                    <option value="all">{{ __('pricing.all_status') }}</option>
                    <option value="active">{{ __('pricing.active') }}</option>
                    <option value="inactive">{{ __('pricing.inactive') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary rounded-pill w-100" id="exportPricing">
                        <i class="fas fa-download me-1"></i> {{ __('pricing.export') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Car Types Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list-check me-2 text-primary"></i>{{ __('pricing.car_types_list') }}
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ count($carTypes ?? []) }} {{ __('pricing.records') }}
                </span>
                <button class="btn btn-sm btn-link text-decoration-none" id="refreshTable">
                    <i class="fas fa-rotate-right"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="pricingTable">
                <thead class="bg-light">
                    <tr class="text-muted">
                        <th class="ps-4" style="width: 60px">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>{{ __('pricing.car_type') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="name"></i></th>
                        <th>{{ __('pricing.base_fare') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="base_fare"></i></th>
                        <th>{{ __('pricing.per_km') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="per_km"></i></th>
                        <th>{{ __('pricing.per_minute') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="per_minute"></i></th>
                        <th>{{ __('pricing.capacity') }}</th>
                        <th>{{ __('pricing.status') }}</th>
                        <th class="text-center pe-4">{{ __('pricing.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carTypes ?? [] as $carType)
                    <tr class="pricing-row" data-status="{{ $carType->is_active ? 'active' : 'inactive' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input pricing-checkbox" data-id="{{ $carType->id }}">
                        </td>
                        <td class="fw-semibold">
                            <div class="d-flex align-items-center gap-2">
                                <div class="car-icon">
                                    @php
                                        $carIcons = [
                                            'Economy' => 'fa-car',
                                            'Comfort' => 'fa-car-side',
                                            'Luxury' => 'fa-crown',
                                            'SUV' => 'fa-truck',
                                            'Van' => 'fa-shuttle-van',
                                        ];
                                        $icon = $carIcons[$carType->name ?? 'Economy'] ?? 'fa-car';
                                    @endphp
                                    <i class="fas {{ $icon }} fa-lg text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $carType->name ?? 'N/A' }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-language me-1"></i>
                                        {{ $carType->name_ar ?? $carType->name ?? '' }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-success">${{ number_format($carType->base_fare ?? 0, 2) }}</div>
                            <small class="text-muted">{{ __('pricing.base_fare_label') }}</small>
                        </td>
                        <td>
                            <div class="fw-bold">${{ number_format($carType->per_km_rate ?? 0, 2) }}</div>
                            <small class="text-muted">{{ __('pricing.per_km_label') }}</small>
                        </td>
                        <td>
                            <div class="fw-bold">${{ number_format($carType->per_minute_rate ?? 0, 2) }}</div>
                            <small class="text-muted">{{ __('pricing.per_minute_label') }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                                <i class="fas fa-users me-1"></i> {{ $carType->capacity ?? 0 }} {{ __('pricing.seats') }}
                            </span>
                        </td>
                        <td>
                            @if($carType->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                    <i class="fas fa-circle-check me-1"></i> {{ __('pricing.active') }}
                                </span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">
                                    <i class="fas fa-ban me-1"></i> {{ __('pricing.inactive') }}
                                </span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill me-1 px-3 view-pricing" 
                                        data-id="{{ $carType->id }}"
                                        data-name="{{ $carType->name }}"
                                        data-name-ar="{{ $carType->name_ar ?? '' }}"
                                        data-base-fare="{{ $carType->base_fare }}"
                                        data-per-km="{{ $carType->per_km_rate }}"
                                        data-per-minute="{{ $carType->per_minute_rate }}"
                                        data-capacity="{{ $carType->capacity }}"
                                        data-status="{{ $carType->is_active ? 'active' : 'inactive' }}"
                                        data-description="{{ $carType->description ?? '' }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewPricingModal"
                                        title="{{ __('pricing.view_details') }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill me-1 px-3 edit-pricing"
                                        data-id="{{ $carType->id }}"
                                        data-name="{{ $carType->name }}"
                                        data-name-ar="{{ $carType->name_ar ?? '' }}"
                                        data-base-fare="{{ $carType->base_fare }}"
                                        data-per-km="{{ $carType->per_km_rate }}"
                                        data-per-minute="{{ $carType->per_minute_rate }}"
                                        data-capacity="{{ $carType->capacity }}"
                                        data-status="{{ $carType->is_active ? 'active' : 'inactive' }}"
                                        data-description="{{ $carType->description ?? '' }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editPricingModal"
                                        title="{{ __('pricing.edit') }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 delete-pricing"
                                        data-id="{{ $carType->id }}"
                                        title="{{ __('pricing.delete') }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-car-side fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">{{ __('pricing.no_car_types_found') }}</p>
                            <button class="btn btn-sm btn-primary mt-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#addCarTypeModal">
                                <i class="fas fa-plus me-1"></i>{{ __('pricing.add_first_car_type') }}
                            </button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if(isset($carTypes) && method_exists($carTypes, 'links'))
    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
        {{ $carTypes->links() }}
    </div>
    @endif
</div>

<!-- Add Car Type Modal -->
<div class="modal fade" id="addCarTypeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-plus-circle me-2"></i>{{ __('pricing.add_new_car_type') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCarTypeForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('pricing.car_type_name_en') }}</label>
                            <input type="text" class="form-control rounded-3" name="name" required 
                                   placeholder="{{ __('pricing.enter_car_type_en') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('pricing.car_type_name_ar') }}</label>
                            <input type="text" class="form-control rounded-3" name="name_ar" 
                                   placeholder="{{ __('pricing.enter_car_type_ar') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('pricing.base_fare') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control rounded-3" name="base_fare" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('pricing.per_km_rate') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control rounded-3" name="per_km_rate" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('pricing.per_minute_rate') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control rounded-3" name="per_minute_rate" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('pricing.capacity') }}</label>
                            <input type="number" class="form-control rounded-3" name="capacity" required 
                                   placeholder="{{ __('pricing.number_of_seats') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('pricing.status') }}</label>
                            <select class="form-select rounded-3" name="is_active">
                                <option value="1">{{ __('pricing.active') }}</option>
                                <option value="0">{{ __('pricing.inactive') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('pricing.description') }}</label>
                            <textarea class="form-control rounded-3" name="description" rows="3" 
                                      placeholder="{{ __('pricing.enter_description') }}"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gradient-primary rounded-pill px-4">
                        <i class="fas fa-save me-2"></i>{{ __('pricing.save_car_type') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Car Type Modal -->
<div class="modal fade" id="editPricingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-warning text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-edit me-2"></i>{{ __('pricing.edit_car_type') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPricingForm">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <input type="hidden" name="car_type_id" id="editCarTypeId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('pricing.car_type_name_en') }}</label>
                            <input type="text" class="form-control rounded-3" name="name" id="editName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('pricing.car_type_name_ar') }}</label>
                            <input type="text" class="form-control rounded-3" name="name_ar" id="editNameAr">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('pricing.base_fare') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" name="base_fare" id="editBaseFare" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('pricing.per_km_rate') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" name="per_km_rate" id="editPerKm" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('pricing.per_minute_rate') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" name="per_minute_rate" id="editPerMinute" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('pricing.capacity') }}</label>
                            <input type="number" class="form-control" name="capacity" id="editCapacity" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('pricing.status') }}</label>
                            <select class="form-select" name="is_active" id="editStatus">
                                <option value="1">{{ __('pricing.active') }}</option>
                                <option value="0">{{ __('pricing.inactive') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('pricing.description') }}</label>
                            <textarea class="form-control" name="description" id="editDescription" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gradient-warning rounded-pill px-4">
                        <i class="fas fa-update me-2"></i>{{ __('pricing.update_car_type') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Car Type Modal -->
<div class="modal fade" id="viewPricingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-info text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-info-circle me-2"></i>{{ __('pricing.car_type_details') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="car-type-details">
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

<!-- Bulk Actions Bar -->
<div class="fixed-bottom-actions" id="bulkActions" style="display: none;">
    <div class="container">
        <div class="bulk-actions-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <span id="selectedCount">0</span> {{ __('pricing.car_types_selected') }}
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-sm btn-success rounded-pill bulk-activate">
                        <i class="fas fa-check me-1"></i> {{ __('pricing.activate_selected') }}
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill bulk-deactivate">
                        <i class="fas fa-ban me-1"></i> {{ __('pricing.deactivate_selected') }}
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
    
    .btn-gradient-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
        color: white;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
    
    .car-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 12px;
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
    
    .pricing-row {
        transition: all 0.2s ease;
    }
    
    .pricing-row:hover {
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
    const pricingCheckboxes = document.querySelectorAll('.pricing-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.pricing-checkbox:checked');
        const count = checked.length;
        selectedCountSpan.textContent = count;
        bulkActions.style.display = count > 0 ? 'block' : 'none';
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            pricingCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    pricingCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    document.getElementById('closeBulkActions')?.addEventListener('click', () => {
        bulkActions.style.display = 'none';
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        pricingCheckboxes.forEach(cb => cb.checked = false);
    });
    
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#pricingTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        const status = this.value;
        const rows = document.querySelectorAll('#pricingTable tbody tr');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === status ? '' : 'none';
            }
        });
    });
    
    // View pricing details
    document.querySelectorAll('.view-pricing').forEach(btn => {
        btn.addEventListener('click', function() {
            const details = {
                id: this.dataset.id,
                name: this.dataset.name,
                nameAr: this.dataset.nameAr,
                baseFare: this.dataset.baseFare,
                perKm: this.dataset.perKm,
                perMinute: this.dataset.perMinute,
                capacity: this.dataset.capacity,
                status: this.dataset.status,
                description: this.dataset.description
            };
            
            const modalBody = document.querySelector('#viewPricingModal .car-type-details');
            modalBody.innerHTML = `
                <div class="text-center mb-4">
                    <div class="car-icon mx-auto" style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2);">
                        <i class="fas fa-car fa-2x text-white" style="line-height: 80px;"></i>
                    </div>
                    <h4 class="mt-3 mb-1">${details.name}</h4>
                    <p class="text-muted">${details.nameAr || ''}</p>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="info-box bg-light rounded-3 p-3 text-center">
                            <label class="text-muted small">{{ __('pricing.base_fare') }}</label>
                            <div class="fw-bold text-success fs-4">$${parseFloat(details.baseFare).toFixed(2)}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-light rounded-3 p-3 text-center">
                            <label class="text-muted small">{{ __('pricing.per_km') }}</label>
                            <div class="fw-bold fs-4">$${parseFloat(details.perKm).toFixed(2)}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-light rounded-3 p-3 text-center">
                            <label class="text-muted small">{{ __('pricing.per_minute') }}</label>
                            <div class="fw-bold fs-4">$${parseFloat(details.perMinute).toFixed(2)}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('pricing.capacity') }}</label>
                            <div class="fw-semibold">${details.capacity} {{ __('pricing.seats') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('pricing.status') }}</label>
                            <div class="fw-semibold text-${details.status === 'active' ? 'success' : 'danger'}">${details.status}</div>
                        </div>
                    </div>
                    ${details.description ? `
                    <div class="col-12">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('pricing.description') }}</label>
                            <div class="fw-semibold">${details.description}</div>
                        </div>
                    </div>
                    ` : ''}
                </div>
            `;
        });
    });
    
    // Edit pricing
    document.querySelectorAll('.edit-pricing').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editCarTypeId').value = this.dataset.id;
            document.getElementById('editName').value = this.dataset.name;
            document.getElementById('editNameAr').value = this.dataset.nameAr || '';
            document.getElementById('editBaseFare').value = this.dataset.baseFare;
            document.getElementById('editPerKm').value = this.dataset.perKm;
            document.getElementById('editPerMinute').value = this.dataset.perMinute;
            document.getElementById('editCapacity').value = this.dataset.capacity;
            document.getElementById('editStatus').value = this.dataset.status === 'active' ? '1' : '0';
            document.getElementById('editDescription').value = this.dataset.description || '';
        });
    });
    
    // Delete pricing
    document.querySelectorAll('.delete-pricing').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('{{ __("pricing.delete_confirm") }}')) {
                alert('{{ __("pricing.car_type_deleted") }}');
                location.reload();
            }
        });
    });
    
    // Bulk actions
    document.querySelectorAll('.bulk-activate, .bulk-deactivate').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.classList.contains('bulk-activate') ? 'activated' : 'deactivated';
            alert(`{{ __("pricing.bulk_action") }}: ${action}`);
        });
    });
    
    // Export functionality
    document.getElementById('exportPricing')?.addEventListener('click', () => {
        alert('{{ __("pricing.export_preparing") }}');
    });
    
    // Refresh button
    document.getElementById('refreshTable')?.addEventListener('click', () => {
        location.reload();
    });
    
    // Add form submission
    document.getElementById('addCarTypeForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('{{ __("pricing.car_type_added") }}');
        bootstrap.Modal.getInstance(document.getElementById('addCarTypeModal')).hide();
        location.reload();
    });
    
    // Edit form submission
    document.getElementById('editPricingForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('{{ __("pricing.car_type_updated") }}');
        bootstrap.Modal.getInstance(document.getElementById('editPricingModal')).hide();
        location.reload();
    });
</script>
@endsection