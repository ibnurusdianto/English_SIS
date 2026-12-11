<?php

namespace App\Exports;

use App\Models\Grade;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GradesExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly array $filters = [],
    ) {}

    public function query(): Builder
    {
        return Grade::query()
            ->with(['student.user', 'component.classroom'])
            ->when($this->filters['class_id'] ?? null, fn (Builder $q, $classId) => $q->whereHas('component', fn ($cq) => $cq->where('class_id', $classId)))
            ->when($this->filters['student_id'] ?? null, fn (Builder $q, $studentId) => $q->where('student_id', $studentId))
            ->when($this->filters['tutor_id'] ?? null, fn (Builder $q, $tutorId) => $q->whereHas('component.classroom', fn ($cq) => $cq->where('tutor_id', $tutorId)))
            ->orderBy('grade_component_id')
            ->orderBy('student_id');
    }

    public function headings(): array
    {
        return [
            'Kode Siswa',
            'Nama Siswa',
            'Kelas',
            'Komponen Nilai',
            'Kategori',
            'Skor',
            'Skor Maksimal',
            'Nilai (%)',
            'Catatan',
        ];
    }

    public function map($row): array
    {
        $max = (float) $row->component->max_score;
        $percent = $max > 0 ? round(((float) $row->score / $max) * 100, 1) : 0;

        return [
            $row->student->student_code,
            $row->student->user->name,
            $row->component->classroom->name,
            $row->component->name,
            $row->component->category->label(),
            (float) $row->score,
            $max,
            $percent,
            $row->notes ?? '-',
        ];
    }
}
