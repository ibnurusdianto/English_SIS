<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LearningPerformanceExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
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
            'Course',
            'Materi Selesai',
            'Total Materi',
            'Progres (%)',
            'Rata-rata Kuis (%)',
            'Percobaan Kuis',
            'Rata-rata Tugas (%)',
            'Tugas Dikumpulkan',
            'Total Aktivitas',
        ];
    }

    public function map($row): array
    {
        return [
            $row['student']->student_code,
            $row['student']->user->name,
            $row['student']->level->code,
            $row['classroom']->name,
            $row['course']->title,
            $row['completed_materials'],
            $row['total_materials'],
            $row['progress_percent'],
            $row['quiz_avg'],
            $row['quiz_attempts'],
            $row['assignment_avg'],
            $row['submissions_count'],
            $row['total_activities'],
        ];
    }
}
