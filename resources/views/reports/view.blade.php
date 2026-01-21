@extends('layouts.app')

@section('page-title', ucfirst(str_replace('_', ' ', $reportType)) . ' Report')
@section('page-description', 'Report generated on ' . $reportData['generated_at']->format('F d, Y h:i A'))

@section('page-actions')
    <a href="{{ route('reports.index') }}" class="btn btn-secondary">Back to Reports</a>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Report Summary</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($reportData['summary'] as $key => $value)
                        <div class="col-md-3">
                            <div class="mb-3">
                                <div class="text-muted">{{ ucwords(str_replace('_', ' ', $key)) }}</div>
                                <div class="h3 mb-0">{{ is_numeric($value) ? number_format($value) : $value }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Report Data</h3>
            </div>
            <div class="table-responsive">
                @if($reportType === 'alerts')
                    @include('reports.partials.alerts-table')
                @else
                    @include('reports.partials.drugs-table')
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

