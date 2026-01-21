@extends('layouts.app')

@section('page-title', 'Drug Details')
@section('page-description', 'View drug information')

@section('page-actions')
    @can('edit drugs')
        <a href="{{ route('drugs.edit', $drug) }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>
            Edit Drug
        </a>
    @endcan
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Drug Information</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">Drug Name</div>
                        <div class="datagrid-content">
                            <strong>{{ $drug->drug_name }}</strong>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Category</div>
                        <div class="datagrid-content">
                            {{ $drug->category ? $drug->category->name : ($drug->drug_category ?? 'N/A') }}
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Batch Number</div>
                        <div class="datagrid-content">{{ $drug->batch_number }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Quantity</div>
                        <div class="datagrid-content">
                            <strong>{{ number_format($drug->quantity) }}</strong> units
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Expiry Date</div>
                        <div class="datagrid-content">
                            {{ $drug->expiry_date->format('F d, Y') }}
                            @if($drug->isExpired())
                                <span class="badge bg-danger ms-2">Expired</span>
                            @elseif($drug->isNearExpiry())
                                <span class="badge bg-warning ms-2">Near Expiry ({{ $drug->daysUntilExpiry() }} days)</span>
                            @else
                                <span class="badge bg-success ms-2">{{ $drug->daysUntilExpiry() }} days remaining</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Unit Price</div>
                        <div class="datagrid-content">
                            {{ $drug->unit_price ? '₦' . number_format($drug->unit_price, 2) : 'N/A' }}
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Supplier</div>
                        <div class="datagrid-content">{{ $drug->supplier ?? 'N/A' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Storage Location</div>
                        <div class="datagrid-content">{{ $drug->location ?? 'N/A' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Status</div>
                        <div class="datagrid-content">
                            <span class="badge bg-{{ $drug->getStatusBadgeColor() }}">
                                {{ ucfirst($drug->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Added By</div>
                        <div class="datagrid-content">{{ $drug->user->name }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Date Added</div>
                        <div class="datagrid-content">{{ $drug->created_at->format('F d, Y h:i A') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Last Updated</div>
                        <div class="datagrid-content">{{ $drug->updated_at->format('F d, Y h:i A') }}</div>
                    </div>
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
                @can('edit drugs')
                    <a href="{{ route('drugs.edit', $drug) }}" class="list-group-item list-group-item-action">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>
                        Edit Drug
                    </a>
                @endcan
                @can('delete drugs')
                    <form action="{{ route('drugs.destroy', $drug) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this drug?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="list-group-item list-group-item-action text-danger">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                            Delete Drug
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection

