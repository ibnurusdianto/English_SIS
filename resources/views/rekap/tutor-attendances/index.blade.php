@extends('adminlte::page')

@section('title', 'Absensi Tutor & GPS')

@section('content_header')
    <x-page-header
        title="Absensi Tutor"
        subtitle="Pencatatan kehadiran tutor secara manual maupun presensi selfie dan koordinat GPS"
        :breadcrumbs="[['label' => 'Rekap'], ['label' => 'Absensi Tutor']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 mb-3">
        @if (! $isTutor)
            <div class="col-12 col-lg-5">
                <x-adminlte-card title="Catat Absensi Manual Tutor" theme="primary" outline class="h-100">
                    <form method="POST" action="{{ route('rekap.tutor-attendances.manual') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="ta_tutor_id" class="form-label">Pilih Tutor <span class="text-danger">*</span></label>
                            <select id="ta_tutor_id" name="tutor_id" class="form-select @error('tutor_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Tutor --</option>
                                @foreach ($tutors as $t)
                                    <option value="{{ $t->id }}" @selected((int) old('tutor_id') === $t->id)>{{ $t->user->name }} ({{ $t->employee_code }})</option>
                                @endforeach
                            </select>
                            @error('tutor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="ta_date" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" id="ta_date" name="attendance_date" value="{{ old('attendance_date', now('Asia/Jakarta')->toDateString()) }}" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label for="ta_status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select id="ta_status" name="status" class="form-select" required>
                                    @foreach ($statuses as $st)
                                        <option value="{{ $st->value }}" @selected(old('status', 'hadir') === $st->value)>{{ $st->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="ta_session" class="form-label">Sesi Kelas (Opsional)</label>
                            <select id="ta_session" name="class_session_id" class="form-select">
                                <option value="">-- Umum / Harian --</option>
                                @foreach ($sessions as $ses)
                                    <option value="{{ $ses->id }}">{{ $ses->session_date->format('d/m/Y') }} - {{ $ses->classroom->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ta_notes" class="form-label">Catatan</label>
                            <input type="text" id="ta_notes" name="notes" value="{{ old('notes') }}" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Absensi Manual</button>
                    </form>
                </x-adminlte-card>
            </div>
        @endif

        @if ($isTutor)
            @feature('tutor_selfie_gps')
                <div class="col-12 col-lg-5">
                    <x-adminlte-card title="Presensi Selfie &amp; Lokasi GPS" theme="success" outline class="h-100">
                        <div class="alert alert-light border small mb-3">
                            Lokasi pusat: <code>{{ $gpsSettings['gps_center_latitude'] }}, {{ $gpsSettings['gps_center_longitude'] }}</code> |
                            Radius maks: <strong>{{ $gpsSettings['gps_allowed_radius_meters'] }} meter</strong>
                        </div>
                        <form method="POST" action="{{ route('rekap.tutor-attendances.selfie-gps') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="gps_session" class="form-label">Sesi Mengajar (Opsional)</label>
                                <select id="gps_session" name="class_session_id" class="form-select">
                                    <option value="">-- Presensi Harian --</option>
                                    @foreach ($tutorSessions as $ses)
                                        <option value="{{ $ses->id }}">{{ $ses->session_date->format('d/m/Y') }} - {{ $ses->classroom->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="gps_selfie" class="form-label">Foto Selfie <span class="text-danger">*</span></label>
                                <input type="file" id="gps_selfie" name="selfie" accept="image/jpeg,image/png,image/webp" capture="user" class="form-control @error('selfie') is-invalid @enderror" required>
                                @error('selfie')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label for="gps_lat" class="form-label">Latitude <span class="text-danger">*</span></label>
                                    <input type="number" step="0.000001" id="gps_lat" name="latitude" value="{{ old('latitude', $gpsSettings['gps_center_latitude']) }}" class="form-control @error('latitude') is-invalid @enderror" required>
                                    @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-6">
                                    <label for="gps_lng" class="form-label">Longitude <span class="text-danger">*</span></label>
                                    <input type="number" step="0.000001" id="gps_lng" name="longitude" value="{{ old('longitude', $gpsSettings['gps_center_longitude']) }}" class="form-control @error('longitude') is-invalid @enderror" required>
                                    @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <button type="button" id="btn_detect_gps" class="btn btn-outline-info btn-sm mb-3 w-100">
                                <i class="bi bi-crosshair me-1" aria-hidden="true"></i> Ambil Koordinat GPS Perangkat
                            </button>
                            <div class="mb-3">
                                <label for="gps_notes" class="form-label">Catatan (Opsional)</label>
                                <input type="text" id="gps_notes" name="notes" value="{{ old('notes') }}" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-camera me-1" aria-hidden="true"></i> Kirim Presensi Selfie &amp; GPS
                            </button>
                        </form>
                    </x-adminlte-card>
                </div>
            @endfeature
        @endif

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Riwayat Kehadiran Tutor" theme="info" outline class="h-100">
                <form method="GET" action="{{ route('rekap.tutor-attendances.index') }}" class="row g-2 mb-3 align-items-end">
                    <div class="col-6 col-md-4">
                        <label for="flt_mode" class="form-label form-label-sm">Mode</label>
                        <select id="flt_mode" name="mode" class="form-select form-select-sm">
                            <option value="">Semua Mode</option>
                            <option value="manual" @selected(($filters['mode'] ?? '') === 'manual')>Manual</option>
                            <option value="selfie_gps" @selected(($filters['mode'] ?? '') === 'selfie_gps')>Selfie + GPS</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <label for="flt_date" class="form-label form-label-sm">Dari Tanggal</label>
                        <input type="date" id="flt_date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                        <a href="{{ route('rekap.tutor-attendances.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Tutor</th>
                            <th scope="col">Mode / Lokasi</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Selfie</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($attendances as $att)
                        <tr>
                            <td>{{ $att->attendance_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $att->tutor->user->name }}</div>
                                <small class="text-muted">{{ $att->classSession?->classroom?->name ?? 'Harian' }}</small>
                            </td>
                            <td>
                                <span class="badge text-bg-light border">{{ $att->mode === 'selfie_gps' ? 'Selfie GPS' : 'Manual' }}</span>
                                @if ($att->distance_meters !== null)
                                    <div class="small text-muted">{{ $att->distance_meters }} m</div>
                                @endif
                            </td>
                            <td>
                                <x-status-badge :color="$att->status->badgeClass()" :label="$att->status->label()" />
                            </td>
                            <td class="text-end">
                                @if ($att->selfie_path)
                                    <a href="{{ route('rekap.tutor-attendances.selfie', $att) }}" target="_blank" class="btn btn-sm btn-outline-primary">Foto</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state icon="bi-calendar-check" title="Belum ada catatan absensi tutor" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
                <div class="mt-3">{{ $attendances->links() }}</div>
            </x-adminlte-card>
        </div>
    </div>
@endsection

@push('js')
<script>
document.getElementById('btn_detect_gps')?.addEventListener('click', function () {
    if (!navigator.geolocation) {
        alert('Browser tidak mendukung deteksi koordinat GPS.');
        return;
    }
    const btn = this;
    btn.disabled = true;
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            document.getElementById('gps_lat').value = pos.coords.latitude.toFixed(6);
            document.getElementById('gps_lng').value = pos.coords.longitude.toFixed(6);
            btn.disabled = false;
        },
        () => {
            alert('Gagal mengambil lokasi GPS. Pastikan izin lokasi diaktifkan.');
            btn.disabled = false;
        }
    );
});
</script>
@endpush
