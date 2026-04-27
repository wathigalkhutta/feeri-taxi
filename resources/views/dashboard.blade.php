@extends('layouts.app')

@section('page-content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-welcome text-white mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-6 fw-bold mb-2">
                            {{ __('Welcome back, Admin!') }} 
                        </h1>
                        <p class="mb-0 opacity-75">
                            {{ __('Here\'s what\'s happening with your ride-sharing platform today.') }}
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <i class="fas fa-chart-simple fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-5">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 stat-card stat-card-1">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fw-semibold">{{ __('Total Users') }}</p>
                        <h2 class="fw-bold mb-0">{{ number_format($totalUsers ?? 0) }}</h2>
                        <small class="text-success mt-2 d-block">
                            <i class="fas fa-arrow-up me-1"></i> +12.5%
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-users fa-2x"></i>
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
                        <p class="text-muted mb-1 fw-semibold">{{ __('Active Drivers') }}</p>
                        <h2 class="fw-bold mb-0">{{ number_format($activeDrivers ?? 0) }}</h2>
                        <small class="text-success mt-2 d-block">
                            <i class="fas fa-check-circle me-1"></i> {{ __('Online now') }}
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-taxi fa-2x"></i>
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
                        <p class="text-muted mb-1 fw-semibold">{{ __('Total Rides') }}</p>
                        <h2 class="fw-bold mb-0">{{ number_format($totalRides ?? 0) }}</h2>
                        <small class="text-info mt-2 d-block">
                            <i class="fas fa-calendar me-1"></i> {{ __('This month') }}
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-car-side fa-2x"></i>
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
                        <p class="text-muted mb-1 fw-semibold">{{ __('Revenue') }}</p>
                        <h2 class="fw-bold mb-0">${{ number_format($totalRevenue ?? 0, 2) }}</h2>
                        <small class="text-success mt-2 d-block">
                            <i class="fas fa-trending-up me-1"></i> +18.2%
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Rides Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-history me-2 text-primary"></i>{{ __('Recent Rides') }}
                    </h5>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill">{{ __('View All') }} →</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">#ID</th>
                                <th>{{ __('User') }}</th>
                                <th>{{ __('Driver') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-end pe-4">{{ __('Fare') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentRides ?? [] as $ride)
                            <tr>
                                <td class="ps-4 fw-bold text-primary">#{{ $ride->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-2">
                                            {{ substr($ride->user->name ?? 'N/A', 0, 1) }}
                                        </div>
                                        <span>{{ $ride->user->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-id-card text-muted me-2"></i>
                                        {{ $ride->driver->user->name ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusBadge = [
                                            'completed' => 'bg-success',
                                            'pending' => 'bg-warning',
                                            'cancelled' => 'bg-danger',
                                            'in_progress' => 'bg-info'
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusBadge[$ride->status] ?? 'bg-secondary' }} rounded-pill px-3 py-2">
                                        <i class="fas fa-{{ $ride->status == 'completed' ? 'check' : ($ride->status == 'pending' ? 'clock' : 'times') }} me-1"></i>
                                        {{ ucfirst($ride->status ?? 'N/A') }}
                                    </span>
                                </td>
                                <td class="text-end pe-4 fw-bold text-success">
                                    ${{ number_format($ride->fare ?? 0, 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-car-side fa-3x mb-3 opacity-25 d-block"></i>
                                    {{ __('No rides found') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats & Charts -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>{{ __('Quick Stats') }}
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="stats-list">
                    <div class="stat-item mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">{{ __('Average Rating') }}</span>
                            <span class="text-warning fw-bold">
                                @php $rating = $avgRating ?? 0; @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($rating))
                                        <i class="fas fa-star"></i>
                                    @elseif($i - $rating <= 0.5)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                                <span class="ms-2 text-dark">{{ number_format($rating, 1) }}</span>
                            </span>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: {{ ($rating / 5) * 100 }}%"></div>
                        </div>
                    </div>
                    
                    <div class="stat-item mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">{{ __('Completed Rides') }}</span>
                            <span class="text-success fw-bold">{{ number_format($completedRides ?? 0) }}</span>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ (($completedRides ?? 0) / max(1, $totalRides ?? 1)) * 100 }}%"></div>
                        </div>
                    </div>
                    
                    <div class="stat-item mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">{{ __('Cancelled Rides') }}</span>
                            <span class="text-danger fw-bold">{{ number_format($cancelledRides ?? 0) }}</span>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: {{ (($cancelledRides ?? 0) / max(1, $totalRides ?? 1)) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Earnings Chart -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-chart-line me-2 text-primary"></i>{{ __('Earnings Overview') }}
                </h5>
            </div>
            <div class="card-body p-4">
                <canvas id="earningsChart" height="200"></canvas>
                <div class="mt-3 text-center">
                    <span class="badge bg-primary rounded-pill px-3 py-2">
                        <i class="fas fa-trophy me-1"></i> {{ __('Monthly Growth: +23%') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS Styles -->
<style>
    .bg-gradient-welcome {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .stat-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    
    .stat-card-1 .stat-icon { color: #4f46e5; }
    .stat-card-2 .stat-icon { color: #10b981; }
    .stat-card-3 .stat-icon { color: #3b82f6; }
    .stat-card-4 .stat-icon { color: #f59e0b; }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,0.05);
        border-radius: 15px;
        opacity: 0.8;
    }
    
    .avatar-circle {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 14px;
    }
    
    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
    }
    
    .badge {
        font-weight: 500;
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
    
    .stat-card, .card {
        animation: fadeInUp 0.5s ease-out;
    }
    
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.08) !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart initialization
    const ctx = document.getElementById('earningsChart')?.getContext('2d');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue',
                    data: [1200, 1900, 3000, 2500, 4200, 3800],
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
</script>
@endsection