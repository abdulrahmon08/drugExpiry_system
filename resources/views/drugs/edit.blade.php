@extends('layouts.app')

@section('page-title', 'Edit Drug')
@section('page-description', 'Update drug information')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Drug Information</h3>
            </div>
            <form action="{{ route('drugs.update', $drug) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Drug Name</label>
                                <input type="text" class="form-control @error('drug_name') is-invalid @enderror" 
                                       name="drug_name" value="{{ old('drug_name', $drug->drug_name) }}" required>
                                @error('drug_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Drug Category</label>
                                <select class="form-select @error('drug_category_id') is-invalid @enderror" 
                                        name="drug_category_id">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('drug_category_id', $drug->drug_category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('drug_category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Or enter custom category below</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Custom Category</label>
                                <input type="text" class="form-control @error('drug_category') is-invalid @enderror" 
                                       name="drug_category" value="{{ old('drug_category', $drug->drug_category) }}" 
                                       placeholder="e.g., Antibiotics, Painkillers">
                                @error('drug_category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Batch Number</label>
                                <input type="text" class="form-control @error('batch_number') is-invalid @enderror" 
                                       name="batch_number" value="{{ old('batch_number', $drug->batch_number) }}" required>
                                @error('batch_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label required">Quantity</label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       name="quantity" value="{{ old('quantity', $drug->quantity) }}" min="0" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label required">Expiry Date</label>
                                <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                       name="expiry_date" value="{{ old('expiry_date', $drug->expiry_date->format('Y-m-d')) }}" required>
                                @error('expiry_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Unit Price</label>
                                <input type="number" step="0.01" class="form-control @error('unit_price') is-invalid @enderror" 
                                       name="unit_price" value="{{ old('unit_price', $drug->unit_price) }}" min="0">
                                @error('unit_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Supplier</label>
                                <input type="text" class="form-control @error('supplier') is-invalid @enderror" 
                                       name="supplier" value="{{ old('supplier', $drug->supplier) }}">
                                @error('supplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Storage Location</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                       name="location" value="{{ old('location', $drug->location) }}" 
                                       placeholder="e.g., Shelf A1, Room 101">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                    <option value="active" {{ old('status', $drug->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="expired" {{ old('status', $drug->status) == 'expired' ? 'selected' : '' }}>Expired</option>
                                    <option value="disposed" {{ old('status', $drug->status) == 'disposed' ? 'selected' : '' }}>Disposed</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex">
                        <a href="{{ route('drugs.index') }}" class="btn btn-link">Cancel</a>
                        <button type="submit" class="btn btn-primary ms-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                            Update Drug
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

