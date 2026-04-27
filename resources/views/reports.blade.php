@extends('layouts.app')

@section('page-content')
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2 gradient-text">
                    <i class="fas fa-chart-pie me-2"></i>
                    <span>{{ __('reports.reports_analytics') }}</span>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>{{ __('common.dashboard') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-chart-line me-1"></i>{{ __('reports.reports') }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary rounded-pill px-4" id="scheduleReportBtn">
                    <i class="fas fa-calendar-alt me-2"></i>{{ __('reports.schedule_report') }}
                </button>
                <button class="btn btn-gradient-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#dateRangeModal">
                    <i class="fas fa-calendar-week me-2"></i>{{ __('reports.custom_range') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="row g-4 mb-5">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 stat-card stat-card-1">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fw-semibold">{{ __('reports.total_revenue') }}</p>
                        <h2 class="fw-bold mb-0">${{ number_format($totalRevenue ?? 0, 2) }}</h2>
                        <small class="text-success mt-2 d-block">
                            <i class="fas fa-arrow-up me-1"></i> +{{ $revenueGrowth ?? 12.5 }}%
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 stat-card stat-card-2">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fw-semibold">{{ __('reports.completed_rides') }}</p>
                        <h2 class="fw-bold mb-0">{{ number_format($completedRides ?? 0) }}</h2>
                        <small class="text-success mt-2 d-block">
                            <i class="fas fa-check-circle me-1"></i> {{ __('reports.completion_rate') }}: {{ $completionRate ?? 85 }}%
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 stat-card stat-card-3">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fw-semibold">{{ __('reports.cancelled_rides') }}</p>
                        <h2 class="fw-bold mb-0">{{ number_format($cancelledRides ?? 0) }}</h2>
                        <small class="text-danger mt-2 d-block">
                            <i class="fas fa-chart-line me-1"></i> {{ __('reports.cancellation_rate') }}: {{ $cancellationRate ?? 8.5 }}%
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 stat-card stat-card-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fw-semibold">{{ __('reports.avg_rating') }}</p>
                        <h2 class="fw-bold mb-0">{{ number_format($avgRating ?? 4.8, 1) }}/5</h2>
                        <small class="text-warning mt-2 d-block">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($avgRating ?? 4.8))
                                    <i class="fas fa-star fa-xs"></i>
                                @elseif($i - ($avgRating ?? 4.8) <= 0.5)
                                    <i class="fas fa-star-half-alt fa-xs"></i>
                                @else
                                    <i class="far fa-star fa-xs"></i>
                                @endif
                            @endfor
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-star fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-line me-2 text-primary"></i>{{ __('reports.revenue_overview') }}
                    </h5>
                    <select class="form-select form-select-sm w-auto rounded-pill" id="chartPeriod">
                        <option value="weekly">{{ __('reports.weekly') }}</option>
                        <option value="monthly" selected>{{ __('reports.monthly') }}</option>
                        <option value="yearly">{{ __('reports.yearly') }}</option>
                    </select>
                </div>
            </div>
            <div class="card-body p-4">
                <canvas id="revenueChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>{{ __('reports.rides_distribution') }}
                </h5>
            </div>
            <div class="card-body p-4">
                <canvas id="ridesChart" height="250"></canvas>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-success me-2"></i> {{ __('reports.completed') }}</span>
                        <span class="fw-bold">{{ number_format($completedRides ?? 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-danger me-2"></i> {{ __('reports.cancelled') }}</span>
                        <span class="fw-bold">{{ number_format($cancelledRides ?? 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="fas fa-circle text-warning me-2"></i> {{ __('reports.pending') }}</span>
                        <span class="fw-bold">{{ number_format($pendingRides ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Reports Section -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <h5 class="mb-0 fw-bold">
            <i class="fas fa-download me-2 text-primary"></i>{{ __('reports.export_reports') }}
        </h5>
        <p class="text-muted small mt-2">{{ __('reports.export_description') }}</p>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-3">
                <button class="btn btn-gradient-revenue w-100 rounded-3 py-3" id="exportRevenue">
                    <i class="fas fa-dollar-sign fa-2x d-block mb-2"></i>
                    <span class="fw-semibold">{{ __('reports.revenue_report') }}</span>
                    <small class="d-block text-muted">{{ __('reports.export_csv_pdf') }}</small>
                </button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-gradient-rides w-100 rounded-3 py-3" id="exportRides">
                    <i class="fas fa-car-side fa-2x d-block mb-2"></i>
                    <span class="fw-semibold">{{ __('reports.rides_report') }}</span>
                    <small class="d-block text-muted">{{ __('reports.export_csv_pdf') }}</small>
                </button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-gradient-users w-100 rounded-3 py-3" id="exportUsers">
                    <i class="fas fa-users fa-2x d-block mb-2"></i>
                    <span class="fw-semibold">{{ __('reports.users_report') }}</span>
                    <small class="d-block text-muted">{{ __('reports.export_csv_pdf') }}</small>
                </button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-gradient-drivers w-100 rounded-3 py-3" id="exportDrivers">
                    <i class="fas fa-id-card fa-2x d-block mb-2"></i>
                    <span class="fw-semibold">{{ __('reports.drivers_report') }}</span>
                    <small class="d-block text-muted">{{ __('reports.export_csv_pdf') }}</small>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Table -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <h5 class="mb-0 fw-bold">
            <i class="fas fa-table me-2 text-primary"></i>{{ __('reports.detailed_statistics') }}
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">{{ __('reports.metric') }}</th>
                        <th>{{ __('reports.current_period') }}</th>
                        <th>{{ __('reports.previous_period') }}</th>
                        <th class="pe-4">{{ __('reports.change') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 fw-semibold">{{ __('reports.total_rides') }}</td>
                        <td>{{ number_format($currentPeriodRides ?? 1245) }}</td>
                        <td>{{ number_format($previousPeriodRides ?? 1120) }}</td>
                        <td class="pe-4 text-success">+{{ number_format((($currentPeriodRides ?? 1245) - ($previousPeriodRides ?? 1120)) / ($previousPeriodRides ?? 1120) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-semibold">{{ __('reports.total_revenue') }}</td>
                        <td>${{ number_format($currentPeriodRevenue ?? 28500, 2) }}</td>
                        <td>${{ number_format($previousPeriodRevenue ?? 25400, 2) }}</td>
                        <td class="pe-4 text-success">+{{ number_format((($currentPeriodRevenue ?? 28500) - ($previousPeriodRevenue ?? 25400)) / ($previousPeriodRevenue ?? 25400) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-semibold">{{ __('reports.active_users') }}</td>
                        <td>{{ number_format($currentPeriodActiveUsers ?? 3580) }}</td>
                        <td>{{ number_format($previousPeriodActiveUsers ?? 3210) }}</td>
                        <td class="pe-4 text-success">+{{ number_format((($currentPeriodActiveUsers ?? 3580) - ($previousPeriodActiveUsers ?? 3210)) / ($previousPeriodActiveUsers ?? 3210) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-semibold">{{ __('reports.active_drivers') }}</td>
                        <td>{{ number_format($currentPeriodActiveDrivers ?? 450) }}</td>
                        <td>{{ number_format($previousPeriodActiveDrivers ?? 410) }}</td>
                        <td class="pe-4 text-success">+{{ number_format((($currentPeriodActiveDrivers ?? 450) - ($previousPeriodActiveDrivers ?? 410)) / ($previousPeriodActiveDrivers ?? 410) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-semibold">{{ __('reports.avg_rating') }}</td>
                        <td>{{ number_format($currentPeriodAvgRating ?? 4.8, 1) }}/5</td>
                        <td>{{ number_format($previousPeriodAvgRating ?? 4.7, 1) }}/5</td>
                        <td class="pe-4 text-success">+0.1 ⭐</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Date Range Modal -->
<div class="modal fade" id="dateRangeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-calendar-alt text-primary me-2"></i>{{ __('reports.select_date_range') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('reports.from_date') }}</label>
                        <input type="date" class="form-control rounded-3" id="reportFromDate">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('reports.to_date') }}</label>
                        <input type="date" class="form-control rounded-3" id="reportToDate">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">{{ __('reports.report_type') }}</label>
                        <select class="form-select rounded-3" id="reportType">
                            <option value="revenue">{{ __('reports.revenue_report') }}</option>
                            <option value="rides">{{ __('reports.rides_report') }}</option>
                            <option value="users">{{ __('reports.users_report') }}</option>
                            <option value="drivers">{{ __('reports.drivers_report') }}</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4" id="generateReport">
                    <i class="fas fa-chart-line me-2"></i>{{ __('reports.generate_report') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Schedule Report Modal -->
<div class="modal fade" id="scheduleReportModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-clock text-primary me-2"></i>{{ __('reports.schedule_auto_report') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">{{ __('reports.report_type') }}</label>
                        <select class="form-select rounded-3" id="scheduleReportType">
                            <option value="revenue">{{ __('reports.revenue_report') }}</option>
                            <option value="rides">{{ __('reports.rides_report') }}</option>
                            <option value="users">{{ __('reports.users_report') }}</option>
                            <option value="drivers">{{ __('reports.drivers_report') }}</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">{{ __('reports.frequency') }}</label>
                        <select class="form-select rounded-3" id="frequency">
                            <option value="daily">{{ __('reports.daily') }}</option>
                            <option value="weekly">{{ __('reports.weekly') }}</option>
                            <option value="monthly">{{ __('reports.monthly') }}</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">{{ __('reports.recipient_email') }}</label>
                        <input type="email" class="form-control rounded-3" id="recipientEmail" placeholder="admin@example.com">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sendNow">
                            <label class="form-check-label" for="sendNow">
                                {{ __('reports.send_now') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('common.cancel') }}
                </button>
                <button type="button" class="btn btn-gradient-primary rounded-pill px-4" id="saveSchedule">
                    <i class="fas fa-save me-2"></i>{{ __('reports.save_schedule') }}
                </button>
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
    
    .btn-gradient-revenue {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-revenue:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
        color: white;
    }
    
    .btn-gradient-rides {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-rides:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-gradient-users {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-users:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
        color: white;
    }
    
    .btn-gradient-drivers {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-drivers:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
        color: white;
    }
    
    .stat-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    
    .stat-card-1 .stat-icon { color: #10b981; }
    .stat-card-2 .stat-icon { color: #3b82f6; }
    .stat-card-3 .stat-icon { color: #ef4444; }
    .stat-card-4 .stat-icon { color: #f59e0b; }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,0.05);
        border-radius: 15px;
        opacity: 0.8;
    }
    
    .card {
        animation: fadeInUp 0.5s ease-out;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart')?.getContext('2d');
    let revenueChart;
    
    if (revenueCtx) {
        revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: '{{ __("reports.revenue") }}',
                    data: [12500, 14200, 15800, 17200, 18900, 21000, 23500, 25800, 27200, 29100, 31200, 33500],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Rides Distribution Chart (Pie)
    const ridesCtx = document.getElementById('ridesChart')?.getContext('2d');
    if (ridesCtx) {
        new Chart(ridesCtx, {
            type: 'pie',
            data: {
                labels: ['{{ __("reports.completed") }}', '{{ __("reports.cancelled") }}', '{{ __("reports.pending") }}'],
                datasets: [{
                    data: [{{ $completedRides ?? 1245 }}, {{ $cancelledRides ?? 145 }}, {{ $pendingRides ?? 89 }}],
                    backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    // Chart period change
    document.getElementById('chartPeriod')?.addEventListener('change', function() {
        const period = this.value;
        let data, labels;
        
        if (period === 'weekly') {
            labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            data = [3200, 3800, 4100, 4300, 5200, 6100, 5800];
        } else if (period === 'monthly') {
            labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            data = [12500, 14200, 15800, 17200, 18900, 21000, 23500, 25800, 27200, 29100, 31200, 33500];
        } else {
            labels = ['2020', '2021', '2022', '2023', '2024'];
            data = [145000, 189000, 245000, 312000, 398000];
        }
        
        if (revenueChart) {
            revenueChart.data.labels = labels;
            revenueChart.data.datasets[0].data = data;
            revenueChart.update();
        }
    });
    
    // Export buttons
    document.getElementById('exportRevenue')?.addEventListener('click', () => {
        alert('{{ __("reports.exporting_revenue") }}');
    });
    
    document.getElementById('exportRides')?.addEventListener('click', () => {
        alert('{{ __("reports.exporting_rides") }}');
    });
    
    document.getElementById('exportUsers')?.addEventListener('click', () => {
        alert('{{ __("reports.exporting_users") }}');
    });
    
    document.getElementById('exportDrivers')?.addEventListener('click', () => {
        alert('{{ __("reports.exporting_drivers") }}');
    });
    
    // Generate report
    document.getElementById('generateReport')?.addEventListener('click', () => {
        const fromDate = document.getElementById('reportFromDate').value;
        const toDate = document.getElementById('reportToDate').value;
        const reportType = document.getElementById('reportType').value;
        
        if (!fromDate || !toDate) {
            alert('{{ __("reports.select_date_range_warning") }}');
            return;
        }
        
        alert(`{{ __("reports.generating_report") }}: ${reportType}\n{{ __("reports.date_range") }}: ${fromDate} - ${toDate}`);
        bootstrap.Modal.getInstance(document.getElementById('dateRangeModal')).hide();
    });
    
    // Schedule report
    document.getElementById('scheduleReportBtn')?.addEventListener('click', () => {
        new bootstrap.Modal(document.getElementById('scheduleReportModal')).show();
    });
    
    document.getElementById('saveSchedule')?.addEventListener('click', () => {
        const reportType = document.getElementById('scheduleReportType').value;
        const frequency = document.getElementById('frequency').value;
        const email = document.getElementById('recipientEmail').value;
        
        if (!email) {
            alert('{{ __("reports.enter_recipient_email") }}');
            return;
        }
        
        alert(`{{ __("reports.report_scheduled") }}\n{{ __("reports.report_type") }}: ${reportType}\n{{ __("reports.frequency") }}: ${frequency}\n{{ __("reports.recipient") }}: ${email}`);
        bootstrap.Modal.getInstance(document.getElementById('scheduleReportModal')).hide();
    });
</script>
@endsection