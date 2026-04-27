@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-credit-card me-2"></i>
                    <span>{{ __('payments.payments_management') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-money-bill-wave me-1"></i>{{ __('payments.payments') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary rounded-pill px-4" id="exportPayments">
                    <i class="fas fa-download me-2"></i>{{ __('payments.export_report') }}
                </button>
                <button class="btn btn-gradient-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter me-2"></i>{{ __('payments.filter') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('payments.total_revenue') }}</p>
                    <h3 class="text-white fw-bold mb-0">${{ number_format($totalRevenue ?? 0, 2) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-dollar-sign fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('payments.total_transactions') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($totalTransactions ?? count($payments ?? [])) }}</h3>
                </div>
                <div class="stat-icon-mini">
                    <i class="fas fa-exchange-alt fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card-mini bg-gradient-purple">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('payments.completed_payments') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($completedPayments ?? 0) }}</h3>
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
                    <p class="text-white-50 mb-1 small fw-semibold">{{ __('payments.pending_payments') }}</p>
                    <h3 class="text-white fw-bold mb-0">{{ number_format($pendingPayments ?? 0) }}</h3>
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
                           placeholder="{{ __('payments.search_payments') }}...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="statusFilter">
                    <option value="all">{{ __('payments.all_status') }}</option>
                    <option value="completed">{{ __('payments.completed') }}</option>
                    <option value="pending">{{ __('payments.pending') }}</option>
                    <option value="failed">{{ __('payments.failed') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select rounded-pill" id="methodFilter">
                    <option value="all">{{ __('payments.all_methods') }}</option>
                    <option value="credit_card">{{ __('payments.credit_card') }}</option>
                    <option value="paypal">{{ __('payments.paypal') }}</option>
                    <option value="cash">{{ __('payments.cash') }}</option>
                    <option value="wallet">{{ __('payments.wallet') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary rounded-pill w-100" id="dateRangeBtn">
                        <i class="fas fa-calendar-alt me-1"></i> {{ __('payments.date_range') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payments Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list me-2 text-primary"></i>{{ __('payments.payments_list') }}
            </h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ count($payments ?? []) }} {{ __('payments.transactions') }}
                </span>
                <button class="btn btn-sm btn-link text-decoration-none" id="refreshTable">
                    <i class="fas fa-rotate-right"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="paymentsTable">
                <thead class="bg-light">
                    <tr class="text-muted">
                        <th class="ps-4" style="width: 60px">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>{{ __('payments.id') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="id"></i></th>
                        <th>{{ __('payments.user') }}</th>
                        <th>{{ __('payments.amount') }} <i class="fas fa-sort ms-1 sort-icon opacity-50" data-column="amount"></i></th>
                        <th>{{ __('payments.method') }}</th>
                        <th>{{ __('payments.status') }}</th>
                        <th>{{ __('payments.date') }}</th>
                        <th>{{ __('payments.transaction_id') }}</th>
                        <th class="text-center pe-4">{{ __('payments.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments ?? [] as $payment)
                    <tr class="payment-row" data-status="{{ $payment->status ?? 'pending' }}" data-method="{{ $payment->payment_method ?? '' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input payment-checkbox" data-id="{{ $payment->id }}">
                        </td>
                        <td class="fw-semibold text-primary">#{{ $payment->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($payment->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $payment->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $payment->user->email ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-success">${{ number_format($payment->amount ?? 0, 2) }}</div>
                            <small class="text-muted">
                                @if(($payment->commission ?? 0) > 0)
                                    {{ __('payments.commission') }}: ${{ number_format($payment->commission ?? 0, 2) }}
                                @endif
                            </small>
                        </td>
                        <td>
                            @php
                                $methodConfig = [
                                    'credit_card' => ['class' => 'bg-primary', 'icon' => 'fa-credit-card', 'text' => __('payments.credit_card')],
                                    'paypal' => ['class' => 'bg-info', 'icon' => 'fa-paypal', 'text' => __('payments.paypal')],
                                    'cash' => ['class' => 'bg-success', 'icon' => 'fa-money-bill', 'text' => __('payments.cash')],
                                    'wallet' => ['class' => 'bg-warning', 'icon' => 'fa-wallet', 'text' => __('payments.wallet')],
                                ];
                                $config = $methodConfig[$payment->payment_method ?? 'credit_card'] ?? $methodConfig['credit_card'];
                            @endphp
                            <span class="badge {{ $config['class'] }} bg-opacity-10 text-{{ str_replace('bg-', '', $config['class']) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $config['icon'] }} me-1"></i> {{ $config['text'] }}
                            </span>
                        </td>
                        <td>
                            @php
                                $statusConfig = [
                                    'completed' => ['class' => 'bg-success', 'icon' => 'fa-check-circle', 'text' => __('payments.completed')],
                                    'pending' => ['class' => 'bg-warning', 'icon' => 'fa-clock', 'text' => __('payments.pending')],
                                    'failed' => ['class' => 'bg-danger', 'icon' => 'fa-times-circle', 'text' => __('payments.failed')],
                                ];
                                $statusConf = $statusConfig[$payment->status ?? 'pending'] ?? $statusConfig['pending'];
                            @endphp
                            <span class="badge {{ $statusConf['class'] }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusConf['class']) }} rounded-pill px-3 py-2">
                                <i class="fas {{ $statusConf['icon'] }} me-1"></i> {{ $statusConf['text'] }}
                            </span>
                        </td>
                        <td>
                            <div class="small">
                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                {{ $payment->created_at ? $payment->created_at->format('M d, Y') : 'N/A' }}
                            </div>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $payment->created_at ? $payment->created_at->format('h:i A') : '' }}
                            </small>
                        </td>
                        <td>
                            <code class="small">{{ $payment->transaction_id ?? '—' }}</code>
                        </td>
                        <td class="text-center pe-4">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill me-1 px-3 view-payment" 
                                        data-id="{{ $payment->id }}"
                                        data-user="{{ $payment->user->name ?? 'N/A' }}"
                                        data-email="{{ $payment->user->email ?? '' }}"
                                        data-amount="{{ $payment->amount }}"
                                        data-method="{{ $payment->payment_method }}"
                                        data-status="{{ $payment->status }}"
                                        data-transaction="{{ $payment->transaction_id }}"
                                        data-date="{{ $payment->created_at }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewPaymentModal"
                                        title="{{ __('payments.view_details') }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($payment->status === 'pending')
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill me-1 px-3 confirm-payment"
                                        data-id="{{ $payment->id }}"
                                        title="{{ __('payments.confirm_payment') }}">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                                @if($payment->status !== 'completed')
                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill me-1 px-3 edit-payment"
                                        data-id="{{ $payment->id }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editPaymentModal"
                                        title="{{ __('payments.edit') }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 receipt-payment"
                                        data-id="{{ $payment->id }}"
                                        title="{{ __('payments.download_receipt') }}">
                                    <i class="fas fa-receipt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-credit-card fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">{{ __('payments.no_payments_found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if(isset($payments) && method_exists($payments, 'links'))
    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
        {{ $payments->links() }}
    </div>
    @endif
</div>

<!-- View Payment Modal -->
<div class="modal fade" id="viewPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4 bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-receipt me-2"></i>{{ __('payments.payment_details') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="payment-details">
                    <!-- Dynamic content will be inserted here -->
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.close') }}
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4 print-receipt">
                    <i class="fas fa-print me-2"></i>{{ __('payments.print_receipt') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Payment Modal -->
<div class="modal fade" id="editPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-edit text-warning me-2"></i>{{ __('payments.edit_payment') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPaymentForm">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <input type="hidden" name="payment_id" id="editPaymentId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('payments.amount') }}</label>
                            <input type="number" class="form-control rounded-3" name="amount" id="editAmount" step="0.01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('payments.payment_method') }}</label>
                            <select class="form-select rounded-3" name="payment_method" id="editMethod">
                                <option value="credit_card">{{ __('payments.credit_card') }}</option>
                                <option value="paypal">{{ __('payments.paypal') }}</option>
                                <option value="cash">{{ __('payments.cash') }}</option>
                                <option value="wallet">{{ __('payments.wallet') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('payments.status') }}</label>
                            <select class="form-select rounded-3" name="status" id="editStatus">
                                <option value="pending">{{ __('payments.pending') }}</option>
                                <option value="completed">{{ __('payments.completed') }}</option>
                                <option value="failed">{{ __('payments.failed') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('payments.transaction_id') }}</label>
                            <input type="text" class="form-control rounded-3" name="transaction_id" id="editTransactionId">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-gradient-primary rounded-pill px-4">
                        <i class="fas fa-save me-2"></i>{{ __('payments.update_payment') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Date Range Modal -->
<div class="modal fade" id="dateRangeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-calendar-alt text-primary me-2"></i>{{ __('payments.select_date_range') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('payments.from_date') }}</label>
                        <input type="date" class="form-control rounded-3" id="fromDate">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('payments.to_date') }}</label>
                        <input type="date" class="form-control rounded-3" id="toDate">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4" id="applyDateRange">
                    <i class="fas fa-check me-2"></i>{{ __('payments.apply_filter') }}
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
                    <span id="selectedCount">0</span> {{ __('payments.payments_selected') }}
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-sm btn-success rounded-pill bulk-complete">
                        <i class="fas fa-check-double me-1"></i> {{ __('payments.mark_completed') }}
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill bulk-failed">
                        <i class="fas fa-times-circle me-1"></i> {{ __('payments.mark_failed') }}
                    </button>
                    <button class="btn btn-sm btn-info rounded-pill bulk-export">
                        <i class="fas fa-download me-1"></i> {{ __('payments.export_selected') }}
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
    
    .bg-gradient-green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    
    .bg-gradient-blue {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }
    
    .bg-gradient-purple {
        background: linear-gradient(135deg, #5b247a 0%, #1bceda 100%);
    }
    
    .bg-gradient-orange {
        background: linear-gradient(135deg, #f12711 0%, #f5af19 100%);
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
    
    .payment-row {
        transition: all 0.2s ease;
    }
    
    .payment-row:hover {
        background-color: #f9fafb;
    }
    
    code {
        background: #f1f3f4;
        padding: 2px 6px;
        border-radius: 6px;
        font-size: 0.75rem;
    }
    
    @media (max-width: 768px) {
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .stat-card-mini h3 {
            font-size: 1.25rem;
        }
        
        code {
            font-size: 0.65rem;
        }
    }
</style>

<script>
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const paymentCheckboxes = document.querySelectorAll('.payment-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.payment-checkbox:checked');
        const count = checked.length;
        selectedCountSpan.textContent = count;
        bulkActions.style.display = count > 0 ? 'block' : 'none';
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            paymentCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    paymentCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    document.getElementById('closeBulkActions')?.addEventListener('click', () => {
        bulkActions.style.display = 'none';
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        paymentCheckboxes.forEach(cb => cb.checked = false);
    });
    
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#paymentsTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        const status = this.value;
        const rows = document.querySelectorAll('#paymentsTable tbody tr');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === status ? '' : 'none';
            }
        });
    });
    
    // Method filter
    document.getElementById('methodFilter')?.addEventListener('change', function() {
        const method = this.value;
        const rows = document.querySelectorAll('#paymentsTable tbody tr');
        
        rows.forEach(row => {
            if (method === 'all') {
                row.style.display = '';
            } else {
                const rowMethod = row.getAttribute('data-method');
                row.style.display = rowMethod === method ? '' : 'none';
            }
        });
    });
    
    // View payment details
    document.querySelectorAll('.view-payment').forEach(btn => {
        btn.addEventListener('click', function() {
            const details = {
                id: this.dataset.id,
                user: this.dataset.user,
                email: this.dataset.email,
                amount: this.dataset.amount,
                method: this.dataset.method,
                status: this.dataset.status,
                transaction: this.dataset.transaction,
                date: this.dataset.date
            };
            
            const statusClass = details.status === 'completed' ? 'success' : (details.status === 'pending' ? 'warning' : 'danger');
            const methodIcons = {
                'credit_card': 'fa-credit-card',
                'paypal': 'fa-paypal',
                'cash': 'fa-money-bill',
                'wallet': 'fa-wallet'
            };
            
            const modalBody = document.querySelector('#viewPaymentModal .payment-details');
            modalBody.innerHTML = `
                <div class="text-center mb-4">
                    <div class="payment-icon mb-3">
                        <i class="fas ${methodIcons[details.method] || 'fa-credit-card'} fa-3x text-primary"></i>
                    </div>
                    <h3 class="text-success fw-bold">$${parseFloat(details.amount).toLocaleString()}</h3>
                    <p class="text-muted">{{ __('payments.payment_amount') }}</p>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('payments.transaction_id') }}</label>
                            <div class="fw-semibold"><code>${details.transaction || '—'}</code></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('payments.date') }}</label>
                            <div class="fw-semibold">${new Date(details.date).toLocaleDateString()}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('payments.user') }}</label>
                            <div class="fw-semibold">${details.user}</div>
                            <small class="text-muted">${details.email}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('payments.payment_method') }}</label>
                            <div class="fw-semibold text-capitalize">${details.method.replace('_', ' ')}</div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="info-box bg-light rounded-3 p-3">
                            <label class="text-muted small">{{ __('payments.status') }}</label>
                            <div class="fw-semibold text-${statusClass} text-capitalize">${details.status}</div>
                        </div>
                    </div>
                </div>
            `;
        });
    });
    
    // Confirm payment
    document.querySelectorAll('.confirm-payment').forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('{{ __("payments.confirm_ payment_confirm") }}')) {
                alert('{{ __("payments.payment_confirmed") }}');
                location.reload();
            }
        });
    });
    
    // Edit payment
    document.querySelectorAll('.edit-payment').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editPaymentId').value = this.dataset.id;
            // Add logic to populate form with payment data
        });
    });
    
    // Receipt download
    document.querySelectorAll('.receipt-payment').forEach(btn => {
        btn.addEventListener('click', function() {
            alert('{{ __("payments.receipt_downloaded") }}');
        });
    });
    
    // Date range picker
    document.getElementById('dateRangeBtn')?.addEventListener('click', () => {
        new bootstrap.Modal(document.getElementById('dateRangeModal')).show();
    });
    
    document.getElementById('applyDateRange')?.addEventListener('click', () => {
        const from = document.getElementById('fromDate').value;
        const to = document.getElementById('toDate').value;
        alert(`{{ __("payments.filter_applied") }}: ${from} - ${to}`);
        bootstrap.Modal.getInstance(document.getElementById('dateRangeModal')).hide();
    });
    
    // Bulk actions
    document.querySelectorAll('.bulk-complete, .bulk-failed, .bulk-export').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.classList.contains('bulk-complete') ? 'completed' :
                          this.classList.contains('bulk-failed') ? 'failed' : 'exported';
            alert(`{{ __("payments.bulk_action") }}: ${action}`);
        });
    });
    
    // Export functionality
    document.getElementById('exportPayments')?.addEventListener('click', () => {
        alert('{{ __("payments.export_preparing") }}');
    });
    
    // Refresh button
    document.getElementById('refreshTable')?.addEventListener('click', () => {
        location.reload();
    });
    
    // Edit form submission
    document.getElementById('editPaymentForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('{{ __("payments.payment_updated") }}');
        bootstrap.Modal.getInstance(document.getElementById('editPaymentModal')).hide();
        location.reload();
    });
    
    // Print receipt
    document.querySelector('.print-receipt')?.addEventListener('click', () => {
        window.print();
    });
</script>
@endsection