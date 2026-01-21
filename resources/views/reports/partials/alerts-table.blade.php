<table class="table table-vcenter card-table">
    <thead>
        <tr>
            <th>Type</th>
            <th>Drug Name</th>
            <th>Batch Number</th>
            <th>Message</th>
            <th>Status</th>
            <th>Date Generated</th>
            <th>Resolved By</th>
        </tr>
    </thead>
    <tbody>
        @forelse($reportData['alerts'] as $alert)
            <tr>
                <td>
                    @if($alert->alert_type === 'expired')
                        <span class="badge bg-danger">Expired</span>
                    @else
                        <span class="badge bg-warning">Near Expiry</span>
                    @endif
                </td>
                <td>{{ $alert->drug->drug_name }}</td>
                <td>{{ $alert->drug->batch_number }}</td>
                <td>{{ $alert->alert_message }}</td>
                <td>
                    <span class="badge bg-{{ $alert->status === 'active' ? 'danger' : ($alert->status === 'resolved' ? 'success' : 'secondary') }}">
                        {{ ucfirst($alert->status) }}
                    </span>
                </td>
                <td>{{ $alert->created_at->format('M d, Y h:i A') }}</td>
                <td>{{ $alert->user ? $alert->user->name : '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center py-4">No alerts found</td>
            </tr>
        @endforelse
    </tbody>
</table>

