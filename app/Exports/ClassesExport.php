<?php

namespace App\Exports;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClassesExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return Classroom::query()
            ->with(['level', 'tutor.user'])
            ->withCount(['activeEnrollments'])
            ->filter($this->filters)
            ->orderBy('code');
    }

    public function headings(): array
    {
        return [
            'Kode Kelas',
            'Nama Kelas',
            'Jenjang',
            'Tutor Pengampu',
            'Tahun Ajaran',
            'Siswa Aktif',
            'Kapasitas',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->code,
            $row->name,
            $row->level->code,
            $row->tutor?->user?->name ?? 'Belum ditentukan',
            $row->academic_year,
            $row->active_enrollments_count,
            $row->capacity,
            $row->status->label(),
        ];
    }
}
