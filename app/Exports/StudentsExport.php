<?php

namespace App\Exports;

use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return Student::query()
            ->with(['user', 'level', 'guardians.user'])
            ->filter($this->filters)
            ->orderBy('student_code');
    }

    public function headings(): array
    {
        return [
            'Kode Siswa',
            'Nama Lengkap',
            'Email',
            'Jenjang',
            'Tingkat / Kelas Sekolah',
            'Asal Sekolah',
            'Orang Tua / Wali',
            'Status',
            'Tanggal Bergabung',
        ];
    }

    public function map($row): array
    {
        $guardians = $row->guardians
            ->map(fn ($guardian) => $guardian->user->name)
            ->implode(', ');

        return [
            $row->student_code,
            $row->user->name,
            $row->user->email,
            $row->level->code.' - '.$row->level->name,
            $row->grade_label ?? '-',
            $row->school_name ?? '-',
            $guardians !== '' ? $guardians : '-',
            $row->status->label(),
            $row->joined_at?->format('d/m/Y') ?? '-',
        ];
    }
}
