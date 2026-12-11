<?php

namespace App\Exports;

use App\Models\GuestbookEntry;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GuestbookExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return GuestbookEntry::query()
            ->with('recordedBy')
            ->filter($this->filters)
            ->latest('visited_at');
    }

    public function headings(): array
    {
        return [
            'Waktu Kunjungan',
            'Nama Pengunjung',
            'Kelas / Instansi',
            'Tujuan Kunjungan',
            'Catatan',
            'Petugas Pencatat',
        ];
    }

    public function map($row): array
    {
        return [
            $row->visited_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i'),
            $row->name,
            $row->affiliation,
            $row->purpose,
            $row->notes ?? '-',
            $row->recordedBy?->name ?? 'Mandiri (Kiosk)',
        ];
    }
}
