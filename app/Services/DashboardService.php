<?php

namespace App\Services;

use App\Enums\ClassroomStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\StudentStatus;
use App\Models\Classroom;
use App\Models\Guardian;
use App\Models\Level;
use App\Models\Student;
use App\Models\Tutor;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardService
{
    public function adminMetrics(): array
    {
        $activeStudentsCount = Student::query()->active()->count();
        $activeClassesCount = Classroom::query()->active()->count();
        $activeTutorsCount = Tutor::query()->active()->count();
        $totalGuardiansCount = Guardian::query()->count();

        $averageAttendanceRate = $this->calculateAverageAttendanceRate();
        $monthlyPaymentsTotal = $this->calculateMonthlyPaymentsTotal();

        $levels = Level::query()
            ->withCount(['students as active_students_count' => fn ($q) => $q->where('status', StudentStatus::Active->value)])
            ->orderBy('sort_order')
            ->get();

        $levelChartCategories = $levels->pluck('code')->all();
        $levelChartSeries = [[
            'name' => 'Siswa Aktif',
            'data' => $levels->pluck('active_students_count')->map(fn ($v) => (int) $v)->all(),
            'color' => '#0d6efd',
        ]];

        $trendData = $this->studentRegistrationTrend();

        $recentStudents = Student::query()
            ->with(['user', 'level'])
            ->latest()
            ->limit(5)
            ->get();

        return [
            'activeStudentsCount' => $activeStudentsCount,
            'activeClassesCount' => $activeClassesCount,
            'activeTutorsCount' => $activeTutorsCount,
            'totalGuardiansCount' => $totalGuardiansCount,
            'averageAttendanceRate' => $averageAttendanceRate,
            'monthlyPaymentsTotal' => $monthlyPaymentsTotal,
            'levelChartCategories' => $levelChartCategories,
            'levelChartSeries' => $levelChartSeries,
            'trendCategories' => $trendData['categories'],
            'trendSeries' => $trendData['series'],
            'recentStudents' => $recentStudents,
        ];
    }

    public function tutorMetrics(Tutor $tutor): array
    {
        $classes = $tutor->classes()
            ->with(['level'])
            ->withCount(['activeEnrollments'])
            ->where('status', ClassroomStatus::Active->value)
            ->orderBy('name')
            ->get();

        $totalStudents = $classes->sum('active_enrollments_count');
        $todaySchedules = collect();

        if (Schema::hasTable('schedules')) {
            $todayDayOfWeek = now()->dayOfWeekIso;
            $todaySchedules = DB::table('schedules')
                ->join('classes', 'classes.id', '=', 'schedules.class_id')
                ->where('schedules.is_active', true)
                ->where('schedules.day_of_week', $todayDayOfWeek)
                ->where(function ($q) use ($tutor): void {
                    $q->where('schedules.tutor_id', $tutor->id)
                        ->orWhere('classes.tutor_id', $tutor->id);
                })
                ->select('schedules.*', 'classes.name as class_name')
                ->orderBy('schedules.start_time')
                ->get();
        }

        return [
            'classes' => $classes,
            'totalClasses' => $classes->count(),
            'totalStudents' => $totalStudents,
            'todaySchedules' => $todaySchedules,
        ];
    }

    public function siswaMetrics(Student $student): array
    {
        $enrollments = $student->enrollments()
            ->with(['classroom.level', 'classroom.tutor.user'])
            ->where('status', EnrollmentStatus::Active->value)
            ->get();

        $completedMaterials = 0;
        $totalMaterials = 0;
        if (Schema::hasTable('material_progress') && Schema::hasTable('materials') && Schema::hasTable('courses')) {
            $classIds = $enrollments->pluck('class_id');
            $studentMaterialIds = DB::table('materials')
                ->join('modules', 'modules.id', '=', 'materials.module_id')
                ->join('courses', 'courses.id', '=', 'modules.course_id')
                ->whereIn('courses.class_id', $classIds)
                ->where('courses.is_published', true)
                ->where('modules.is_published', true)
                ->where('materials.is_published', true)
                ->pluck('materials.id');

            $totalMaterials = $studentMaterialIds->count();
            if ($totalMaterials > 0) {
                $completedMaterials = (int) DB::table('material_progress')
                    ->where('student_id', $student->id)
                    ->whereIn('material_id', $studentMaterialIds)
                    ->whereNotNull('completed_at')
                    ->count();
            }
        }

        $progressPercent = $totalMaterials > 0
            ? (int) round(($completedMaterials / $totalMaterials) * 100)
            : 0;

        return [
            'student' => $student->loadMissing(['user', 'level']),
            'enrollments' => $enrollments,
            'progressPercent' => $progressPercent,
            'completedMaterials' => $completedMaterials,
            'totalMaterials' => $totalMaterials,
        ];
    }

    public function orangtuaMetrics(Guardian $guardian): array
    {
        $children = $guardian->students()
            ->with([
                'user',
                'level',
                'enrollments' => fn ($q) => $q->where('status', EnrollmentStatus::Active->value)->with(['classroom.tutor.user', 'classroom.level']),
            ])
            ->get();

        return [
            'guardian' => $guardian->loadMissing('user'),
            'children' => $children,
        ];
    }

    private function calculateAverageAttendanceRate(): float
    {
        if (! Schema::hasTable('attendances')) {
            return 0.0;
        }

        $total = DB::table('attendances')->count();
        if ($total === 0) {
            return 0.0;
        }

        $present = DB::table('attendances')->where('status', 'hadir')->count();

        return round(($present / $total) * 100, 1);
    }

    private function calculateMonthlyPaymentsTotal(): float
    {
        if (! Schema::hasTable('payments')) {
            return 0.0;
        }

        return (float) DB::table('payments')
            ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');
    }

    private function studentRegistrationTrend(): array
    {
        $categories = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $categories[] = $month->translatedFormat('M Y');
            $counts[] = Student::query()
                ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                ->count();
        }

        return [
            'categories' => $categories,
            'series' => [[
                'name' => 'Pendaftaran Siswa',
                'data' => $counts,
                'color' => '#198754',
            ]],
        ];
    }
}
