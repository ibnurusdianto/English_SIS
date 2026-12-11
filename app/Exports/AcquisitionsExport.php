<?php

namespace App\Exports;

use App\Models\Acquisition;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AcquisitionsExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return Acquisition::query()
            ->with(['requester', 'reviewer'])
            ->filter($this->filters)
            ->latest();
    }

    public function headings(): array
    {
        return [
            'Tanggal Usulan',
            'Judul Buku',
            'Pengarang',
            'ISBN',
            'Kategori',
            'Jenjang',
            'Jumlah',
            'Perkiraan Harga',
            'Pemohon',
            'Supplier',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->created_at?->timezone('Asia/Jakarta')->format('d/m/Y'),
            $row->title,
            $row->author,
            $row->isbn ?? '-',
            $row->category,
            $row->reading_level,
            $row->quantity,
            $row->estimated_price,
            $row->requester?->name ?? '-',
            $row->supplier ?? '-',
            $row->status->label(),
        ];
    }
}
