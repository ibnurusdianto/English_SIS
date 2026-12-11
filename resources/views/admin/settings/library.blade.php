@extends('adminlte::page')

@section('title', 'Pengaturan Perpustakaan')

@section('content_header')
    <x-page-header
        title="Pengaturan Perpustakaan"
        subtitle="Atur tarif denda, batas pinjam, dan jadwal pengingat"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Pengaturan Perpustakaan']]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.settings.features') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-toggles me-1" aria-hidden="true"></i> Status Feature Flag
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Parameter Sirkulasi, Denda &amp; Pengingat" theme="primary" outline>
        <form method="POST" action="{{ route('admin.settings.library.update') }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="library_fine_rate_per_day" type="number" label="Tarif Denda per Hari (Rp)" :value="$settings['library_fine_rate_per_day']" min="0" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="library_fine_max_cap" type="number" label="Batas Maksimal Denda (Rp)" :value="$settings['library_fine_max_cap']" min="0" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="library_loan_duration_days" type="number" label="Durasi Pinjam Default (Hari)" :value="$settings['library_loan_duration_days']" min="1" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="library_max_active_loans_per_member" type="number" label="Maks Pinjaman per Anggota" :value="$settings['library_max_active_loans_per_member']" min="1" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="library_max_renewals" type="number" label="Maks Perpanjangan (kali)" :value="$settings['library_max_renewals']" min="0" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="library_renewal_days" type="number" label="Hari Tambah Perpanjangan" :value="$settings['library_renewal_days']" min="1" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="library_reminder_days_before" type="number" label="Hari Pengingat (H-N)" :value="$settings['library_reminder_days_before']" min="0" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="library_reminder_overdue_interval_days" type="number" label="Interval Pengingat Terlambat (Hari)" :value="$settings['library_reminder_overdue_interval_days']" min="1" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="library_reminder_send_time" type="time" label="Jam Kirim Pengingat (WIB)" :value="$settings['library_reminder_send_time']" required />
                </div>
                <div class="col-12 col-md-6">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" id="library_fine_exclude_holidays" name="library_fine_exclude_holidays" value="1"
                            @checked(old('library_fine_exclude_holidays', $settings['library_fine_exclude_holidays']))>
                        <label class="form-check-label" for="library_fine_exclude_holidays">Kecualikan Hari Libur dari Perhitungan Denda</label>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" id="library_block_borrow_on_unpaid_fine" name="library_block_borrow_on_unpaid_fine" value="1"
                            @checked(old('library_block_borrow_on_unpaid_fine', $settings['library_block_borrow_on_unpaid_fine']))>
                        <label class="form-check-label" for="library_block_borrow_on_unpaid_fine">Blokir Peminjaman Baru Jika Ada Denda Belum Lunas</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </x-adminlte-card>

    @feature('tutor_selfie_gps')
        <x-adminlte-card title="Pengaturan Lokasi &amp; Radius Presensi GPS Tutor" theme="info" outline class="mt-3">
            <form method="POST" action="{{ route('admin.settings.attendance.update') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <x-form-field name="gps_center_latitude" type="number" step="0.000001" label="Latitude Lokasi Pusat" :value="$gpsSettings['gps_center_latitude']" required />
                    </div>
                    <div class="col-12 col-md-4">
                        <x-form-field name="gps_center_longitude" type="number" step="0.000001" label="Longitude Lokasi Pusat" :value="$gpsSettings['gps_center_longitude']" required />
                    </div>
                    <div class="col-12 col-md-4">
                        <x-form-field name="gps_allowed_radius_meters" type="number" label="Radius Maksimal (Meter)" :value="$gpsSettings['gps_allowed_radius_meters']" min="10" max="10000" required />
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="gps_require_within_radius" name="gps_require_within_radius" value="1"
                                @checked(old('gps_require_within_radius', $gpsSettings['gps_require_within_radius']))>
                            <label class="form-check-label" for="gps_require_within_radius">Tolak presensi GPS tutor jika jarak berada di luar radius</label>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-info text-white">
                        <i class="bi bi-geo-alt me-1" aria-hidden="true"></i> Simpan Pengaturan GPS
                    </button>
                </div>
            </form>
        </x-adminlte-card>
    @endfeature
@endsection
