<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceRecapExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly Collection $rows,
    ) {}

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'Kode Siswa',
            'Nama Siswa',
            'Jenjang',
            'Kelas',
            'Total Pertemuan',
            'Hadir',
            'Izin',
            'Sakit',
            'Alpa',
            'Persentase Kehadiran (%)',
        ];
    }

    public function map($row): array
    {
        return [
            $row['student']->student_code,
            $row['student']->user->name,
            $row['student']->level->code,
            $row['classroom']->name,
            $row['total'],
            $row['hadir'],
            $row['izin'],
            $row['sakit'],
            $row['alpa'],
            $row['percentage'],
        ];
    }
}
