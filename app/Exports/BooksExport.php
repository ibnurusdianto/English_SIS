<?php

namespace App\Exports;

use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return Book::query()->filter($this->filters)->orderBy('title');
    }

    public function headings(): array
    {
        return [
            'Kode Buku',
            'Judul',
            'Pengarang',
            'Kategori',
            'ISBN',
            'Penerbit',
            'Tahun',
            'Level Bacaan',
            'Stok Tersedia',
            'Total Stok',
            'Lokasi Rak',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->code,
            $row->title,
            $row->author,
            $row->category,
            $row->isbn ?? '-',
            $row->publisher ?? '-',
            $row->published_year ?? '-',
            $row->reading_level ?? '-',
            $row->available_stock,
            $row->total_stock,
            $row->location ?? '-',
            $row->status->label(),
        ];
    }
}
