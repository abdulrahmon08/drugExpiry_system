@extends('layouts.app')

@section('page-title', 'Alert Details')
@section('page-description', 'View alert information')

@section('page-actions')
    @if($alert->status === 'active')
        @can('resolve alerts')
            <form action="{{ route('alerts.resolve', $alert) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                    Resolve Alert
                </button>
            </form>
        @endcan
        @can('dismiss alerts')
            <form action="{{ route('alerts.dismiss', $alert) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                    Dismiss Alert
                </button>
            </form>
        @endcan
    @endif
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Alert Information</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">Alert Type</div>
                        <div class="datagrid-content">
                            @if($alert->alert_type === 'expired')
                                <span class="badge bg-danger">Expired Drug</span>
                            @else
                                <span class="badge bg-warning">Near Expiry</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Status</div>
                        <div class="datagrid-content">
                            @if($alert->status === 'active')
                                <span class="badge bg-danger">Active</span>
                            @elseif($alert->status === 'resolved')
                                <span class="badge bg-success">Resolved</span>
                            @else
                                <span class="badge bg-secondary">Dismissed</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Alert Message</div>
                        <div class="datagrid-content">
                            <p class="mb-0">{{ $alert->alert_message }}</p>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Date Generated</div>
                        <div class="datagrid-content">
                            {{ $alert->created_at->format('F d, Y h:i A') }}
                            <small class="text-muted d-block">{{ $alert->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @if($alert->resolved_at)
                        <div class="datagrid-item">
                            <div class="datagrid-title">Resolved At</div>
                            <div class="datagrid-content">
                                {{ $alert->resolved_at->format('F d, Y h:i A') }}
                                <small class="text-muted d-block">{{ $alert->resolved_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endif
                    @if($alert->user)
                        <div class="datagrid-item">
                            <div class="datagrid-title">Resolved By</div>
                            <div class="datagrid-content">{{ $alert->user->name }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Drug Information -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Related Drug Information</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">Drug Name</div>
                        <div class="datagrid-content">
                            <strong>{{ $alert->drug->drug_name }}</strong>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Batch Number</div>
                        <div class="datagrid-content">{{ $alert->drug->batch_number }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Category</div>
                        <div class="datagrid-content">
                            {{ $alert->drug->category ? $alert->drug->category->name : ($alert->drug->drug_category ?? 'N/A') }}
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Quantity</div>
                        <div class="datagrid-content">{{ number_format($alert->drug->quantity) }} units</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Expiry Date</div>
                        <div class="datagrid-content">
                            {{ $alert->drug->expiry_date->format('F d, Y') }}
                            @if($alert->drug->isExpired())
                                <span class="badge bg-danger ms-2">Expired</span>
                            @elseif($alert->drug->isNearExpiry())
                                <span class="badge bg-warning ms-2">Near Expiry</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Status</div>
                        <div class="datagrid-content">
                            <span class="badge bg-{{ $alert->drug->getStatusBadgeColor() }}">
                                {{ ucfirst($alert->drug->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('drugs.show', $alert->drug) }}" class="btn btn-primary">
                        View Drug Details
                    </a>
                    <a href="{{ route('drugs.edit', $alert->drug) }}" class="btn btn-secondary">
                        Edit Drug
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="list-group list-group-flush">
                @if($alert->status === 'active')
                    @can('resolve alerts')
                        <form action="{{ route('alerts.resolve', $alert) }}" method="POST">
                            @csrf
                            <button type="submit" class="list-group-item list-group-item-action">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                                Resolve Alert
                            </button>
                        </form>
                    @endcan
                    @can('dismiss alerts')
                        <form action="{{ route('alerts.dismiss', $alert) }}" method="POST">
                            @csrf
                            <button type="submit" class="list-group-item list-group-item-action">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                                Dismiss Alert
                            </button>
                        </form>
                    @endcan
                @endif
                <a href="{{ route('drugs.show', $alert->drug) }}" class="list-group-item list-group-item-action">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 8l-4 4l4 4" /><path d="M17 8l4 4l-4 4" /><path d="M14 4l-4 16" /></svg>
                    View Drug
                </a>
                <a href="{{ route('alerts.index') }}" class="list-group-item list-group-item-action">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-5 0l0 -7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v7" /><path d="M5 12l14 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /></svg>
                    Back to Alerts
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

