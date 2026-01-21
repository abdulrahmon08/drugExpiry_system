@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-description', 'Welcome to Drug Expiry Validation System')

@php
    $totalDrugs = \App\Models\Drug::count();
    $activeDrugs = \App\Models\Drug::where('status', 'active')->count();
    $expiredDrugs = \App\Models\Drug::expired()->count();
    $nearExpiryDrugs = \App\Models\Drug::nearExpiry()->count();
    $disposedDrugs = \App\Models\Drug::where('status', 'disposed')->count();
    $activeAlerts = \App\Models\Alert::where('status', 'active')->count();
    $resolvedAlerts = \App\Models\Alert::where('status', 'resolved')->count();
    $totalValue = \App\Models\Drug::where('status', 'active')->get()->sum(function($drug) {
        return $drug->quantity * ($drug->unit_price ?? 0);
    });
    
    $recentAlerts = \App\Models\Alert::with(['drug'])->where('status', 'active')->orderBy('created_at', 'desc')->limit(5)->get();
    $recentDrugs = \App\Models\Drug::with(['user', 'category'])->orderBy('created_at', 'desc')->limit(5)->get();
    
    // Chart data - Drugs by status
    $statusData = [
        'active' => $activeDrugs,
        'expired' => $expiredDrugs,
        'near_expiry' => $nearExpiryDrugs,
        'disposed' => $disposedDrugs,
    ];
    
    // Chart data - Alerts by type
    $alertTypeData = [
        'expired' => \App\Models\Alert::where('alert_type', 'expired')->where('status', 'active')->count(),
        'near_expiry' => \App\Models\Alert::where('alert_type', 'near_expiry')->where('status', 'active')->count(),
    ];
    
    // Chart data - Drugs added in last 6 months
    $monthlyData = [];
    for ($i = 5; $i >= 0; $i--) {
        $date = now()->subMonths($i);
        $count = \App\Models\Drug::whereYear('created_at', $date->year)
            ->whereMonth('created_at', $date->month)
            ->count();
        $monthlyData[] = [
            'month' => $date->format('M Y'),
            'count' => $count
        ];
    }
@endphp


@section('content')
<!-- Statistics Cards -->
<div class="row row-deck row-cards mb-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Total Drugs</div>
                </div>
                <div class="h1 mb-3">{{ number_format($totalDrugs) }}</div>
                <div class="d-flex mb-2">
                    <div>Active drugs in inventory</div>
                </div>
                <div class="progress progress-sm">
                    <div class="progress-bar" style="width: {{ $totalDrugs > 0 ? ($activeDrugs / $totalDrugs * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Expired Drugs</div>
                </div>
                <div class="h1 mb-3 text-danger">{{ number_format($expiredDrugs) }}</div>
                <div class="d-flex mb-2">
                    <div>Drugs that have expired</div>
                </div>
                @if($expiredDrugs > 0)
                    <a href="{{ route('drugs.index', ['status' => 'expired']) }}" class="btn btn-sm btn-danger">
                        View Expired
                    </a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Near Expiry</div>
                </div>
                <div class="h1 mb-3 text-warning">{{ number_format($nearExpiryDrugs) }}</div>
                <div class="d-flex mb-2">
                    <div>Drugs expiring soon</div>
                </div>
                @if($nearExpiryDrugs > 0)
                    <a href="{{ route('drugs.index', ['status' => 'near_expiry']) }}" class="btn btn-sm btn-warning">
                        View Near Expiry
                    </a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Active Alerts</div>
                </div>
                <div class="h1 mb-3 text-info">
                    <a href="{{ route('alerts.index') }}" class="text-info text-decoration-none">
                        {{ number_format($activeAlerts) }}
                    </a>
                </div>
                <div class="d-flex mb-2">
                    <div>Unresolved alerts</div>
                </div>
                @if($activeAlerts > 0)
                    <a href="{{ route('alerts.index') }}" class="btn btn-sm btn-info">
                        View Alerts
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Additional Statistics -->
<div class="row row-deck row-cards mb-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Active Drugs</div>
                </div>
                <div class="h1 mb-3 text-success">{{ number_format($activeDrugs) }}</div>
                <div class="d-flex mb-2">
                    <div>Currently active</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Total Value</div>
                </div>
                <div class="h1 mb-3">₦{{ number_format($totalValue, 2) }}</div>
                <div class="d-flex mb-2">
                    <div>Inventory value</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Resolved Alerts</div>
                </div>
                <div class="h1 mb-3 text-success">{{ number_format($resolvedAlerts) }}</div>
                <div class="d-flex mb-2">
                    <div>Alerts resolved</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Disposed Drugs</div>
                </div>
                <div class="h1 mb-3 text-secondary">{{ number_format($disposedDrugs) }}</div>
                <div class="d-flex mb-2">
                    <div>Drugs disposed</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row row-deck row-cards mb-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Drugs by Status</h3>
            </div>
            <div class="card-body">
                <canvas id="statusChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Active Alerts by Type</h3>
            </div>
            <div class="card-body">
                <canvas id="alertTypeChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Trends -->
<div class="row row-deck row-cards mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Drugs Added (Last 6 Months)</h3>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Row -->
<div class="row row-deck row-cards mt-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Alerts</h3>
                <div class="card-actions">
                    <a href="{{ route('alerts.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
            </div>
            <div class="card-body">
                @if($recentAlerts->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentAlerts as $alert)
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        @if($alert->alert_type === 'expired')
                                            <span class="badge bg-danger">Expired</span>
                                        @else
                                            <span class="badge bg-warning">Near Expiry</span>
                                        @endif
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            <a href="{{ route('drugs.show', $alert->drug) }}" class="text-decoration-none">
                                                {{ $alert->drug->drug_name }}
                                            </a>
                                        </div>
                                        <div class="text-muted">
                                            {{ Str::limit($alert->alert_message, 80) }}
                                        </div>
                                        <small class="text-muted">{{ $alert->created_at->diffForHumans() }}</small>
                                    </div>
                                    <div class="col-auto">
                                        <a href="{{ route('alerts.show', $alert) }}" class="btn btn-sm btn-info">
                                            View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty">
                        <div class="empty-img">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="128" height="128" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                <path d="M21 21l-6 -6" />
                            </svg>
                        </div>
                        <p class="empty-title">No active alerts</p>
                        <p class="empty-subtitle text-muted">
                            Great! All alerts are resolved.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Drugs Added</h3>
                <div class="card-actions">
                    <a href="{{ route('drugs.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
            </div>
            <div class="card-body">
                @if($recentDrugs->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentDrugs as $drug)
                            <div class="list-group-item">
                                <div class="font-weight-medium">
                                    <a href="{{ route('drugs.show', $drug) }}" class="text-decoration-none">
                                        {{ $drug->drug_name }}
                                    </a>
                                </div>
                                <div class="text-muted">
                                    <small>Batch: {{ $drug->batch_number }}</small>
                                </div>
                                <div class="text-muted">
                                    <small>Qty: {{ number_format($drug->quantity) }}</small>
                                    <span class="ms-2">
                                        <span class="badge bg-{{ $drug->getStatusBadgeColor() }}">
                                            {{ ucfirst($drug->status) }}
                                        </span>
                                    </span>
                                </div>
                                <small class="text-muted">{{ $drug->created_at->diffForHumans() }}</small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty">
                        <p class="empty-title">No drugs yet</p>
                        <p class="empty-subtitle text-muted">
                            Start by adding your first drug.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row row-deck row-cards mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    @can('create drugs')
                    <div class="col-auto">
                        <a href="{{ route('drugs.create') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                            Add New Drug
                        </a>
                    </div>
                    @endcan
                    <div class="col-auto">
                        <a href="{{ route('drugs.index') }}" class="btn btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 8l-4 4l4 4" /><path d="M17 8l4 4l-4 4" /><path d="M14 4l-4 16" /></svg>
                            View All Drugs
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('alerts.index') }}" class="btn btn-info">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
                            View All Alerts
                        </a>
                    </div>
                    @can('view reports')
                    <div class="col-auto">
                        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /><path d="M9 9l1 0" /><path d="M9 13l6 0" /><path d="M9 17l6 0" /></svg>
                            Generate Report
                        </a>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Drugs by Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Expired', 'Near Expiry', 'Disposed'],
            datasets: [{
                data: [
                    {{ $statusData['active'] }},
                    {{ $statusData['expired'] }},
                    {{ $statusData['near_expiry'] }},
                    {{ $statusData['disposed'] }}
                ],
                backgroundColor: [
                    '#28a745',
                    '#dc3545',
                    '#ffc107',
                    '#6c757d'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Alerts by Type Chart
    const alertTypeCtx = document.getElementById('alertTypeChart').getContext('2d');
    new Chart(alertTypeCtx, {
        type: 'bar',
        data: {
            labels: ['Expired', 'Near Expiry'],
            datasets: [{
                label: 'Active Alerts',
                data: [
                    {{ $alertTypeData['expired'] }},
                    {{ $alertTypeData['near_expiry'] }}
                ],
                backgroundColor: ['#dc3545', '#ffc107']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Monthly Trends Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($monthlyData, 'month')) !!},
            datasets: [{
                label: 'Drugs Added',
                data: {!! json_encode(array_column($monthlyData, 'count')) !!},
                borderColor: '#206bc4',
                backgroundColor: 'rgba(32, 107, 196, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
