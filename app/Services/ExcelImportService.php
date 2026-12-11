<?php

namespace App\Services;

use App\Enums\GuardianRelationship;
use App\Enums\MemberType;
use App\Enums\StudentStatus;
use App\Models\Level;
use App\Models\Member;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ExcelImportService
{
    public function __construct(
        private readonly StudentRegistrationService $studentRegistrationService,
        private readonly MemberService $memberService,
    ) {}

    public function import(string $type, UploadedFile $file, User $actor): array
    {
        $importer = new class implements ToArray
        {
            public function array(array $array): void {}
        };

        $sheets = Excel::toArray($importer, $file);
        $rows = $sheets[0] ?? [];

        if (count($rows) < 2) {
            return [
                'imported' => 0,
                'skipped' => 0,
                'errors' => [[
                    'row' => 1,
                    'messages' => ['File tidak memiliki baris data di bawah header.'],
                ]],
            ];
        }

        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rows[0]);
        $dataRows = array_slice($rows, 1);

        $result = $type === 'members'
            ? $this->importMembers($headers, $dataRows)
            : $this->importStudents($headers, $dataRows);

        activity()
            ->causedBy($actor)
            ->withProperties([
                'type' => $type,
                'imported' => $result['imported'],
                'skipped' => $result['skipped'],
            ])
            ->log("Import Excel {$type}: {$result['imported']} berhasil, {$result['skipped']} dilewati");

        return $result;
    }

    private function importStudents(array $headers, array $dataRows): array
    {
        $levelsByCode = Level::query()->pluck('id', 'code')->all();
        $imported = 0;
        $errors = [];

        foreach ($dataRows as $index => $rawRow) {
            $rowNumber = $index + 2;
            $row = $this->mapRow($headers, $rawRow);

            if ($this->isRowEmpty($row)) {
                continue;
            }

            $validator = Validator::make($row, [
                'nama' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:150', 'unique:users,email'],
                'kata_sandi' => ['required', 'string', 'min:8'],
                'jenjang_kode' => ['required', 'string'],
                'kode_siswa' => ['nullable', 'string', 'max:30', 'unique:students,student_code'],
                'kelas_sekolah' => ['nullable', 'string', 'max:30'],
                'asal_sekolah' => ['nullable', 'string', 'max:150'],
                'tanggal_lahir' => ['nullable', 'date'],
                'nama_orang_tua' => ['nullable', 'string', 'max:120'],
                'email_orang_tua' => ['nullable', 'email', 'max:150'],
                'hp_orang_tua' => ['nullable', 'string', 'max:30'],
            ]);

            $levelCode = strtoupper(trim((string) ($row['jenjang_kode'] ?? '')));
            if (! isset($levelsByCode[$levelCode])) {
                $validator->after(function ($v) use ($levelCode): void {
                    $v->errors()->add('jenjang_kode', "Kode jenjang '{$levelCode}' tidak ditemukan (gunakan SD, SMP, atau SMA).");
                });
            }

            if ($validator->fails()) {
                $errors[] = [
                    'row' => $rowNumber,
                    'messages' => $validator->errors()->all(),
                ];

                continue;
            }

            try {
                $payload = [
                    'name' => $row['nama'],
                    'email' => $row['email'],
                    'password' => $row['kata_sandi'],
                    'level_id' => $levelsByCode[$levelCode],
                    'student_code' => $row['kode_siswa'] ?? null,
                    'grade_label' => $row['kelas_sekolah'] ?? null,
                    'school_name' => $row['asal_sekolah'] ?? null,
                    'birth_date' => ! empty($row['tanggal_lahir']) ? $row['tanggal_lahir'] : null,
                    'status' => StudentStatus::Active->value,
                    'relationship' => GuardianRelationship::Wali->value,
                ];

                if (! empty($row['email_orang_tua']) && ! empty($row['nama_orang_tua'])) {
                    $existingGuardian = User::query()->where('email', $row['email_orang_tua'])->first()?->guardian;
                    if ($existingGuardian !== null) {
                        $payload['guardian_id'] = $existingGuardian->id;
                    } else {
                        $payload['new_guardian_name'] = $row['nama_orang_tua'];
                        $payload['new_guardian_email'] = $row['email_orang_tua'];
                        $payload['new_guardian_phone'] = $row['hp_orang_tua'] ?? null;
                        $payload['new_guardian_password'] = $row['kata_sandi'];
                    }
                }

                $this->studentRegistrationService->register($payload);
                $imported++;
            } catch (Throwable $e) {
                $errors[] = [
                    'row' => $rowNumber,
                    'messages' => [$e->getMessage()],
                ];
            }
        }

        return [
            'imported' => $imported,
            'skipped' => count($errors),
            'errors' => $errors,
        ];
    }

    private function importMembers(array $headers, array $dataRows): array
    {
        $imported = 0;
        $errors = [];

        foreach ($dataRows as $index => $rawRow) {
            $rowNumber = $index + 2;
            $row = $this->mapRow($headers, $rawRow);

            if ($this->isRowEmpty($row)) {
                continue;
            }

            $validator = Validator::make($row, [
                'jenis_anggota' => ['required', 'in:siswa,tutor'],
                'email_pengguna' => ['required', 'email', 'exists:users,email'],
                'kode_anggota' => ['nullable', 'string', 'max:30', 'unique:members,member_code'],
                'batas_pinjaman' => ['nullable', 'integer', 'min:1', 'max:20'],
            ]);

            if ($validator->fails()) {
                $errors[] = [
                    'row' => $rowNumber,
                    'messages' => $validator->errors()->all(),
                ];

                continue;
            }

            $user = User::query()->where('email', $row['email_pengguna'])->first();
            if ($user === null || Member::query()->where('user_id', $user->id)->exists()) {
                $errors[] = [
                    'row' => $rowNumber,
                    'messages' => ['Pengguna tidak ditemukan atau sudah terdaftar sebagai anggota perpustakaan.'],
                ];

                continue;
            }

            try {
                $type = $row['jenis_anggota'];
                $payload = [
                    'member_type' => $type,
                    'member_code' => $row['kode_anggota'] ?? null,
                    'max_loans_override' => ! empty($row['batas_pinjaman']) ? (int) $row['batas_pinjaman'] : null,
                    'is_active' => true,
                ];

                if ($type === MemberType::Siswa->value) {
                    $student = Student::query()->where('user_id', $user->id)->first();
                    if ($student === null) {
                        $errors[] = [
                            'row' => $rowNumber,
                            'messages' => ['Pengguna bukan memiliki profil siswa.'],
                        ];

                        continue;
                    }
                    $payload['student_id'] = $student->id;
                } else {
                    $tutor = Tutor::query()->where('user_id', $user->id)->first();
                    if ($tutor === null) {
                        $errors[] = [
                            'row' => $rowNumber,
                            'messages' => ['Pengguna bukan memiliki profil tutor.'],
                        ];

                        continue;
                    }
                    $payload['tutor_id'] = $tutor->id;
                }

                $this->memberService->register($payload);
                $imported++;
            } catch (Throwable $e) {
                $errors[] = [
                    'row' => $rowNumber,
                    'messages' => [$e->getMessage()],
                ];
            }
        }

        return [
            'imported' => $imported,
            'skipped' => count($errors),
            'errors' => $errors,
        ];
    }

    private function mapRow(array $headers, array $rawRow): array
    {
        $mapped = [];
        foreach ($headers as $colIndex => $header) {
            if ($header === '') {
                continue;
            }
            $value = $rawRow[$colIndex] ?? null;
            $mapped[$header] = is_string($value) ? trim($value) : $value;
        }

        return $mapped;
    }

    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if ($value !== null && trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }
}
