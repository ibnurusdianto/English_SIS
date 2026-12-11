<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Models\ClassSession;
use App\Models\Setting;
use App\Models\Tutor;
use App\Models\TutorAttendance;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TutorAttendanceService
{
    public function gpsSettings(): array
    {
        return [
            'gps_center_latitude' => (float) (Setting::getValue('gps_center_latitude') ?? -6.208763),
            'gps_center_longitude' => (float) (Setting::getValue('gps_center_longitude') ?? 106.845599),
            'gps_allowed_radius_meters' => max(10, (int) (Setting::getValue('gps_allowed_radius_meters') ?? 250)),
            'gps_require_within_radius' => filter_var(
                Setting::getValue('gps_require_within_radius', 'true'),
                FILTER_VALIDATE_BOOLEAN
            ),
        ];
    }

    public function updateGpsSettings(array $data): void
    {
        Setting::setValue('gps_center_latitude', (string) $data['gps_center_latitude'], 'attendance', 'Latitude pusat lokasi bimbel');
        Setting::setValue('gps_center_longitude', (string) $data['gps_center_longitude'], 'attendance', 'Longitude pusat lokasi bimbel');
        Setting::setValue('gps_allowed_radius_meters', (string) $data['gps_allowed_radius_meters'], 'attendance', 'Radius maksimal presensi GPS tutor (meter)');
        Setting::setValue('gps_require_within_radius', ! empty($data['gps_require_within_radius']) ? 'true' : 'false', 'attendance', 'Wajib berada di dalam radius lokasi');
    }

    public function recordManual(array $data, User $actor): TutorAttendance
    {
        $tutor = Tutor::query()->findOrFail($data['tutor_id']);
        $sessionId = ! empty($data['class_session_id']) ? (int) $data['class_session_id'] : null;

        return DB::transaction(function () use ($tutor, $sessionId, $data, $actor): TutorAttendance {
            $attendance = TutorAttendance::query()->create([
                'tutor_id' => $tutor->id,
                'class_session_id' => $sessionId,
                'attendance_date' => $data['attendance_date'],
                'status' => $data['status'],
                'mode' => 'manual',
                'check_in_at' => now('Asia/Jakarta'),
                'is_within_radius' => true,
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $actor->id,
            ]);

            activity()
                ->causedBy($actor)
                ->performedOn($attendance)
                ->log("Mencatat absensi manual tutor ID {$tutor->id}");

            return $attendance;
        });
    }

    public function checkInSelfieGps(Tutor $tutor, array $data, UploadedFile $selfie, User $actor): TutorAttendance
    {
        $gps = $this->gpsSettings();
        $lat = (float) $data['latitude'];
        $lng = (float) $data['longitude'];
        $distance = $this->haversineDistanceMeters(
            $gps['gps_center_latitude'],
            $gps['gps_center_longitude'],
            $lat,
            $lng
        );

        $withinRadius = $distance <= $gps['gps_allowed_radius_meters'];
        if ($gps['gps_require_within_radius'] && ! $withinRadius) {
            throw ValidationException::withMessages([
                'latitude' => "Jarak lokasi Anda ({$distance} m) melebihi radius yang diizinkan ({$gps['gps_allowed_radius_meters']} m).",
            ]);
        }

        if (! empty($data['class_session_id'])) {
            $session = ClassSession::query()->findOrFail($data['class_session_id']);
            if ($session->tutor_id !== $tutor->id && ! $actor->hasRole('admin')) {
                throw ValidationException::withMessages([
                    'class_session_id' => 'Sesi pertemuan bukan milik tutor ini.',
                ]);
            }
        }

        return DB::transaction(function () use ($tutor, $data, $selfie, $actor, $lat, $lng, $distance, $withinRadius): TutorAttendance {
            $selfiePath = $selfie->store('tutor-selfies', 'local');

            $attendance = TutorAttendance::query()->create([
                'tutor_id' => $tutor->id,
                'class_session_id' => ! empty($data['class_session_id']) ? (int) $data['class_session_id'] : null,
                'attendance_date' => now('Asia/Jakarta')->toDateString(),
                'status' => AttendanceStatus::Hadir->value,
                'mode' => 'selfie_gps',
                'check_in_at' => now('Asia/Jakarta'),
                'selfie_path' => $selfiePath,
                'latitude' => $lat,
                'longitude' => $lng,
                'distance_meters' => $distance,
                'is_within_radius' => $withinRadius,
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $actor->id,
            ]);

            activity()
                ->causedBy($actor)
                ->performedOn($attendance)
                ->withProperties(['distance_meters' => $distance, 'within_radius' => $withinRadius])
                ->log("Presensi selfie & GPS tutor ({$distance} m dari lokasi)");

            return $attendance;
        });
    }

    public function haversineDistanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): int
    {
        $earthRadiusMeters = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round($earthRadiusMeters * $c);
    }
}
