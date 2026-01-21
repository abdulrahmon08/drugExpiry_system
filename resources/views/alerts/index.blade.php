@extends('layouts.app')

@section('page-title', 'Alerts')
@section('page-description', 'Manage drug expiry alerts')

@section('page-actions')
    @can('resolve alerts')
        @if($stats['total_active'] > 0)
            <form action="{{ route('alerts.resolve-all') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to resolve all active alerts?');">
                @csrf
                <button type="submit" class="btn btn-success">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                    Resolve All
                </button>
            </form>
        @endif
    @endcan
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="row row-deck row-cards mb-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Active Alerts</div>
                </div>
                <div class="h1 mb-3 text-danger">{{ $stats['total_active'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Expired Drugs</div>
                </div>
                <div class="h1 mb-3 text-danger">{{ $stats['total_expired'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Near Expiry</div>
                </div>
                <div class="h1 mb-3 text-warning">{{ $stats['total_near_expiry'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Resolved</div>
                </div>
                <div class="h1 mb-3 text-success">{{ $stats['total_resolved'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('alerts.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="dismissed" {{ request('status') == 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                            <option value="" {{ !request('status') ? 'selected' : '' }}>All Status</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="expired" {{ request('type') == 'expired' ? 'selected' : '' }}>Expired</option>
                            <option value="near_expiry" {{ request('type') == 'near_expiry' ? 'selected' : '' }}>Near Expiry</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('alerts.index') }}" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Alerts List -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Drug</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Resolved By</th>
                            <th class="w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alerts as $alert)
                            <tr>
                                <td>
                                    @if($alert->alert_type === 'expired')
                                        <span class="badge bg-danger">Expired</span>
                                    @else
                                        <span class="badge bg-warning">Near Expiry</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $alert->drug->drug_name }}</strong>
                                    <small class="text-muted d-block">Batch: {{ $alert->drug->batch_number }}</small>
                                </td>
                                <td>{{ $alert->alert_message }}</td>
                                <td>
                                    @if($alert->status === 'active')
                                        <span class="badge bg-danger">Active</span>
                                    @elseif($alert->status === 'resolved')
                                        <span class="badge bg-success">Resolved</span>
                                    @else
                                        <span class="badge bg-secondary">Dismissed</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $alert->created_at->format('M d, Y') }}
                                    <small class="text-muted d-block">{{ $alert->created_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    @if($alert->user)
                                        {{ $alert->user->name }}
                                        @if($alert->resolved_at)
                                            <small class="text-muted d-block">{{ $alert->resolved_at->format('M d, Y') }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="{{ route('alerts.show', $alert) }}" class="btn btn-sm btn-info" title="View">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>
                                        </a>
                                        @if($alert->status === 'active')
                                            @can('resolve alerts')
                                                <form action="{{ route('alerts.resolve', $alert) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Resolve">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                                                    </button>
                                                </form>
                                            @endcan
                                            @can('dismiss alerts')
                                                <form action="{{ route('alerts.dismiss', $alert) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-secondary" title="Dismiss">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="empty">
                                        <div class="empty-img">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="128" height="128" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                                <path d="M21 21l-6 -6" />
                                            </svg>
                                        </div>
                                        <p class="empty-title">No alerts found</p>
                                        <p class="empty-subtitle text-muted">
                                            @if(request('status') || request('type'))
                                                Try adjusting your filters.
                                            @else
                                                Great! All alerts are resolved.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($alerts->hasPages())
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted">
                        Showing <span>{{ $alerts->firstItem() }}</span> to <span>{{ $alerts->lastItem() }}</span> of <span>{{ $alerts->total() }}</span> alerts
                    </p>
                    <ul class="pagination m-0 ms-auto">
                        {{ $alerts->links() }}
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

