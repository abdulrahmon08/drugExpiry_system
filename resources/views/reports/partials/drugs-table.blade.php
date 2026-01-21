<table class="table table-vcenter card-table">
    <thead>
        <tr>
            <th>Drug Name</th>
            <th>Category</th>
            <th>Batch Number</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Expiry Date</th>
            <th>Status</th>
            <th>Added By</th>
        </tr>
    </thead>
    <tbody>
        @forelse($reportData['drugs'] as $drug)
            <tr>
                <td>{{ $drug->drug_name }}</td>
                <td>{{ $drug->category ? $drug->category->name : ($drug->drug_category ?? 'N/A') }}</td>
                <td>{{ $drug->batch_number }}</td>
                <td>{{ number_format($drug->quantity) }}</td>
                <td>{{ $drug->unit_price ? '₦' . number_format($drug->unit_price, 2) : 'N/A' }}</td>
                <td>{{ $drug->expiry_date->format('M d, Y') }}</td>
                <td>
                    <span class="badge bg-{{ $drug->getStatusBadgeColor() }}">
                        {{ ucfirst($drug->status) }}
                    </span>
                </td>
                <td>{{ $drug->user->name }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center py-4">No drugs found</td>
            </tr>
        @endforelse
    </tbody>
</table>

