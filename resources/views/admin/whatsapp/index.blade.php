@extends('adminlte::page')

@section('title', 'Notifikasi WhatsApp')

@section('content_header')
    <x-page-header
        title="Notifikasi WhatsApp Otomatis (Antrean)"
        subtitle="Kelola pengiriman notifikasi melalui interface NotificationChannel dengan driver yang dapat diganti"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Notifikasi WhatsApp']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-alert theme="{{ $driver === 'log' ? 'info' : 'warning' }}" title="Driver Aktif: {{ strtoupper($driver) }}">
        @if ($driver === 'log')
            Mode pengujian aman aktif (<code>WHATSAPP_DRIVER=log</code>). Pesan ditulis ke log Laravel melalui antrean tanpa mengirim ke gateway eksternal.
        @else
            Mode HTTP Gateway aktif (<code>WHATSAPP_DRIVER=http</code>). Pastikan worker antrean (<code>php artisan queue:work</code>) dan kredensial endpoint telah dikonfigurasi.
        @endif
    </x-adminlte-alert>

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Kirim Pesan Antrean" theme="success" outline>
                <form method="POST" action="{{ route('admin.whatsapp.send') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="wa_guardian_pick" class="form-label">Pilih Orang Tua (Opsional)</label>
                        <select id="wa_guardian_pick" class="form-select" onchange="if(this.value) document.getElementById('wa_recipient').value = this.value;">
                            <option value="">-- Isi nomor manual --</option>
                            @foreach ($guardians as $guardian)
                                <option value="{{ $guardian->phone }}">{{ $guardian->user->name }} ({{ $guardian->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="wa_recipient" class="form-label">Nomor Tujuan WhatsApp <span class="text-danger">*</span></label>
                        <input type="tel" id="wa_recipient" name="recipient" value="{{ old('recipient') }}" class="form-control @error('recipient') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
                        @error('recipient')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="wa_message" class="form-label">Isi Pesan <span class="text-danger">*</span></label>
                        <textarea id="wa_message" name="message" rows="4" class="form-control @error('message') is-invalid @enderror" maxlength="1000" required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-send me-1" aria-hidden="true"></i> Masukkan ke Antrean Pengiriman
                    </button>
                </form>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Riwayat Antrean WhatsApp" theme="primary" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Tujuan</th>
                            <th scope="col">Pesan</th>
                            <th scope="col">Driver</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="d-none d-md-table-cell">Waktu</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($logs as $log)
                        <tr>
                            <td><code>{{ $log->recipient }}</code></td>
                            <td class="small text-break">{{ \Illuminate\Support\Str::limit($log->message, 80) }}</td>
                            <td><span class="badge text-bg-light border">{{ $log->driver }}</span></td>
                            <td>
                                <x-status-badge
                                    :color="$log->status === 'sent' ? 'success' : ($log->status === 'failed' ? 'danger' : 'warning')"
                                    :label="ucfirst($log->status)"
                                />
                            </td>
                            <td class="d-none d-md-table-cell small">{{ ($log->sent_at ?? $log->created_at)?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state icon="bi-chat-dots" title="Belum ada riwayat pengiriman" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
                <div class="mt-3">{{ $logs->links() }}</div>
            </x-adminlte-card>
        </div>
    </div>
@endsection
