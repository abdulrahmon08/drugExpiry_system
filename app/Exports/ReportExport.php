<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected string $reportType;
    protected array $reportData;

    public function __construct(string $reportType, array $reportData)
    {
        $this->reportType = $reportType;
        $this->reportData = $reportData;
    }

    public function collection()
    {
        if ($this->reportType === 'alerts') {
            return collect($this->reportData['alerts']);
        }
        return collect($this->reportData['drugs']);
    }

    public function headings(): array
    {
        if ($this->reportType === 'alerts') {
            return [
                'Alert Type',
                'Drug Name',
                'Batch Number',
                'Message',
                'Status',
                'Date Generated',
                'Resolved By',
                'Resolved At',
            ];
        }

        return [
            'Drug Name',
            'Category',
            'Batch Number',
            'Quantity',
            'Unit Price',
            'Total Value',
            'Expiry Date',
            'Status',
            'Supplier',
            'Location',
            'Added By',
        ];
    }

    public function map($row): array
    {
        if ($this->reportType === 'alerts') {
            return [
                ucfirst(str_replace('_', ' ', $row->alert_type)),
                $row->drug->drug_name,
                $row->drug->batch_number,
                $row->alert_message,
                ucfirst($row->status),
                $row->created_at->format('Y-m-d H:i:s'),
                $row->user ? $row->user->name : '-',
                $row->resolved_at ? $row->resolved_at->format('Y-m-d H:i:s') : '-',
            ];
        }

        return [
            $row->drug_name,
            $row->category ? $row->category->name : ($row->drug_category ?? 'N/A'),
            $row->batch_number,
            $row->quantity,
            $row->unit_price ? number_format($row->unit_price, 2) : '0.00',
            number_format($row->quantity * ($row->unit_price ?? 0), 2),
            $row->expiry_date->format('Y-m-d'),
            ucfirst($row->status),
            $row->supplier ?? '-',
            $row->location ?? '-',
            $row->user->name,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return ucfirst(str_replace('_', ' ', $this->reportType)) . ' Report';
    }
}
