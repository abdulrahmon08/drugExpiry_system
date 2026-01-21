@extends('layouts.app')

@section('page-title', 'Drugs Management')
@section('page-description', 'Manage your drug inventory')

@section('page-actions')
    @can('create drugs')
        <a href="{{ route('drugs.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
            Add New Drug
        </a>
    @endcan
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('drugs.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Search drugs..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                            <option value="near_expiry" {{ request('status') == 'near_expiry' ? 'selected' : '' }}>Near Expiry</option>
                            <option value="disposed" {{ request('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-select">
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date Added</option>
                            <option value="drug_name" {{ request('sort_by') == 'drug_name' ? 'selected' : '' }}>Name</option>
                            <option value="expiry_date" {{ request('sort_by') == 'expiry_date' ? 'selected' : '' }}>Expiry Date</option>
                            <option value="quantity" {{ request('sort_by') == 'quantity' ? 'selected' : '' }}>Quantity</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('drugs.index') }}" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Drug Name</th>
                            <th>Category</th>
                            <th>Batch Number</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Added By</th>
                            <th class="w-1">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drugs as $drug)
                            <tr>
                                <td>
                                    <strong>{{ $drug->drug_name }}</strong>
                                    @if($drug->isNearExpiry())
                                        <span class="badge bg-warning ms-1">Near Expiry</span>
                                    @endif
                                    @if($drug->isExpired())
                                        <span class="badge bg-danger ms-1">Expired</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $drug->category ? $drug->category->name : ($drug->drug_category ?? 'N/A') }}
                                </td>
                                <td>{{ $drug->batch_number }}</td>
                                <td>{{ number_format($drug->quantity) }}</td>
                                <td>
                                    {{ $drug->expiry_date->format('M d, Y') }}
                                    <small class="text-muted d-block">
                                        @if($drug->isExpired())
                                            Expired {{ $drug->expiry_date->diffForHumans() }}
                                        @else
                                            {{ $drug->daysUntilExpiry() }} days remaining
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $drug->getStatusBadgeColor() }}">
                                        {{ ucfirst($drug->status) }}
                                    </span>
                                </td>
                                <td>{{ $drug->user->name }}</td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="{{ route('drugs.show', $drug) }}" class="btn btn-sm btn-info" title="View">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>
                                        </a>
                                        @can('edit drugs')
                                            <a href="{{ route('drugs.edit', $drug) }}" class="btn btn-sm btn-primary" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>
                                            </a>
                                        @endcan
                                        @can('delete drugs')
                                            <form action="{{ route('drugs.destroy', $drug) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this drug?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="empty">
                                        <div class="empty-img">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="128" height="128" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                                            </svg>
                                        </div>
                                        <p class="empty-title">No drugs found</p>
                                        <p class="empty-subtitle text-muted">
                                            Get started by adding your first drug to the system.
                                        </p>
                                        @can('create drugs')
                                            <div class="empty-action">
                                                <a href="{{ route('drugs.create') }}" class="btn btn-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                                                    Add New Drug
                                                </a>
                                            </div>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">
                    Showing <span>{{ $drugs->firstItem() }}</span> to <span>{{ $drugs->lastItem() }}</span> of <span>{{ $drugs->total() }}</span> drugs
                </p>
                <ul class="pagination m-0 ms-auto">
                    {{ $drugs->links() }}
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

