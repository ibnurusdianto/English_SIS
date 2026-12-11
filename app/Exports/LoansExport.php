<?php

namespace App\Exports;

use App\Models\Loan;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LoansExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return Loan::query()
            ->with(['book', 'member.user'])
            ->filter($this->filters)
            ->latest('borrowed_at');
    }

    public function headings(): array
    {
        return [
            'Kode Transaksi',
            'Kode Buku',
            'Judul Buku',
            'No. Anggota',
            'Nama Peminjam',
            'Tanggal Pinjam',
            'Jatuh Tempo',
            'Tanggal Kembali',
            'Perpanjangan',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->loan_code,
            $row->book->code,
            $row->book->title,
            $row->member->member_code,
            $row->member->user->name,
            $row->borrowed_at->format('d/m/Y'),
            $row->due_date->format('d/m/Y'),
            $row->returned_at?->format('d/m/Y') ?? '-',
            $row->renewals_count.'x',
            $row->status->label(),
        ];
    }
}
