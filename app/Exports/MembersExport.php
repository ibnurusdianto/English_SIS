<?php

namespace App\Exports;

use App\Models\Member;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembersExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return Member::query()
            ->with(['user'])
            ->withCount(['activeLoans', 'loans'])
            ->filter($this->filters)
            ->orderBy('member_code');
    }

    public function headings(): array
    {
        return [
            'No. Anggota',
            'Nama',
            'Email',
            'Tipe',
            'Tanggal Bergabung',
            'Pinjaman Aktif',
            'Total Riwayat',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->member_code,
            $row->user->name,
            $row->user->email,
            $row->member_type->label(),
            $row->joined_at->format('d/m/Y'),
            $row->active_loans_count,
            $row->loans_count,
            $row->is_active ? 'Aktif' : 'Nonaktif',
        ];
    }
}
