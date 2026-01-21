<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ ucfirst(str_replace('_', ' ', $reportType)) }} Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .summary { margin-bottom: 20px; }
        .summary-item { margin: 5px 0; }
    </style>
</head>
<body>
    <h1>{{ ucfirst(str_replace('_', ' ', $reportType)) }} Report</h1>
    <p><strong>Generated:</strong> {{ $reportData['generated_at']->format('F d, Y h:i A') }}</p>
    
    <div class="summary">
        <h2>Summary</h2>
        @foreach($reportData['summary'] as $key => $value)
            <div class="summary-item">
                <strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong> 
                {{ is_numeric($value) ? number_format($value) : $value }}
            </div>
        @endforeach
    </div>

    @if($reportType === 'alerts')
        <h2>Alerts</h2>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Drug Name</th>
                    <th>Batch Number</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportData['alerts'] as $alert)
                    <tr>
                        <td>{{ ucfirst(str_replace('_', ' ', $alert->alert_type)) }}</td>
                        <td>{{ $alert->drug->drug_name }}</td>
                        <td>{{ $alert->drug->batch_number }}</td>
                        <td>{{ $alert->alert_message }}</td>
                        <td>{{ ucfirst($alert->status) }}</td>
                        <td>{{ $alert->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <h2>Drugs</h2>
        <table>
            <thead>
                <tr>
                    <th>Drug Name</th>
                    <th>Category</th>
                    <th>Batch Number</th>
                    <th>Quantity</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportData['drugs'] as $drug)
                    <tr>
                        <td>{{ $drug->drug_name }}</td>
                        <td>{{ $drug->category ? $drug->category->name : ($drug->drug_category ?? 'N/A') }}</td>
                        <td>{{ $drug->batch_number }}</td>
                        <td>{{ number_format($drug->quantity) }}</td>
                        <td>{{ $drug->expiry_date->format('M d, Y') }}</td>
                        <td>{{ ucfirst($drug->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>

