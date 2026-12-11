@extends('adminlte::page')

@section('title', 'Latihan Vocabulary (SRS)')

@section('content_header')
    <x-page-header
        title="Latihan Vocabulary Berulang (Spaced Repetition)"
        subtitle="Pelajari kosakata Bahasa Inggris sesuai jenjang dan tingkat kesulitan dengan jadwal ulang adaptif"
        :breadcrumbs="[['label' => 'Pembelajaran'], ['label' => 'Vocabulary SRS']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    @if ($isStudent)
        <div class="{{ ($student->level?->code ?? '') === 'SD' ? 'sd-friendly-ui' : '' }}">
            <x-adminlte-card title="Pilih Tingkat Kesulitan" theme="info" outline class="mb-3">
                <form method="GET" action="{{ route('learning.vocabulary.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="srs_diff" class="form-label form-label-sm">Tingkat Kesulitan</label>
                        <select id="srs_diff" name="difficulty" class="form-select form-select-sm">
                            <option value="">Semua Tingkat ({{ $student->level->code }})</option>
                            @foreach ($difficulties as $diff)
                                <option value="{{ $diff->value }}" @selected(($filters['difficulty'] ?? '') === $diff->value)>{{ $diff->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Tampilkan</button>
                        <a href="{{ route('learning.vocabulary.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                    <div class="col-12 col-md-4 text-md-end small text-muted">
                        Jatuh tempo ulang: <strong>{{ $dueCards->count() }}</strong> dari {{ $allCardsCount }} kartu
                    </div>
                </form>
            </x-adminlte-card>

            @forelse ($dueCards as $card)
                <x-adminlte-card :title="$card->word . ($card->phonetic ? ' (' . $card->phonetic . ')' : '')" theme="primary" outline class="mb-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <span class="badge text-bg-light border">Kesulitan: {{ $card->difficulty->label() }}</span>
                        @if ($card->level)
                            <span class="badge text-bg-info">{{ $card->level->code }}</span>
                        @endif
                    </div>
                    <p class="fs-5 fw-semibold mb-1">Arti: {{ $card->meaning_id }}</p>
                    @if ($card->example_sentence)
                        <p class="text-muted mb-3">Contoh: <em>{{ $card->example_sentence }}</em></p>
                    @endif

                    <form method="POST" action="{{ route('learning.vocabulary.review', $card) }}" class="d-flex flex-wrap gap-2">
                        @csrf
                        <button type="submit" name="quality" value="1" class="btn btn-outline-danger btn-sm">Belum Hafal (Ulang Besok)</button>
                        <button type="submit" name="quality" value="3" class="btn btn-outline-warning text-dark btn-sm">Cukup Ingat</button>
                        <button type="submit" name="quality" value="5" class="btn btn-success btn-sm">Sangat Hafal (+10 pts)</button>
                    </form>
                </x-adminlte-card>
            @empty
                <x-adminlte-card title="Semua Kosakata Hari Ini Selesai" theme="success" outline>
                    <x-empty-state icon="bi-check2-all" title="Tidak ada kartu vocabulary yang jatuh tempo saat ini" message="Kembali lagi nanti untuk pengulangan terjadwal berikutnya." />
                </x-adminlte-card>
            @endforelse
        </div>
    @else
        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <x-adminlte-card title="Tambah Kartu Vocabulary" theme="success" outline>
                    <form method="POST" action="{{ route('learning.vocabulary.store') }}">
                        @csrf
                        <div class="mb-2">
                            <x-form-field name="word" label="Kata Bahasa Inggris" required />
                        </div>
                        <div class="mb-2">
                            <x-form-field name="phonetic" label="Pelafalan (Fonemik)" placeholder="/ˈæp.əl/" />
                        </div>
                        <div class="mb-2">
                            <x-form-field name="meaning_id" label="Arti Bahasa Indonesia" required />
                        </div>
                        <div class="mb-2">
                            <label for="vc_ex" class="form-label">Contoh Kalimat</label>
                            <textarea id="vc_ex" name="example_sentence" rows="2" class="form-control"></textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="vc_level" class="form-label">Jenjang</label>
                                <select id="vc_level" name="level_id" class="form-select">
                                    <option value="">Semua Jenjang</option>
                                    @foreach ($levels as $lvl)
                                        <option value="{{ $lvl->id }}">{{ $lvl->code }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label for="vc_diff" class="form-label">Kesulitan <span class="text-danger">*</span></label>
                                <select id="vc_diff" name="difficulty" class="form-select" required>
                                    @foreach ($difficulties as $diff)
                                        <option value="{{ $diff->value }}">{{ $diff->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan Kosakata</button>
                    </form>
                </x-adminlte-card>
            </div>

            <div class="col-12 col-lg-8">
                <x-adminlte-card title="Bank Kartu Vocabulary" theme="primary" outline>
                    <x-data-table>
                        <x-slot:head>
                            <tr>
                                <th scope="col">Kata</th>
                                <th scope="col">Arti</th>
                                <th scope="col">Jenjang &amp; Kesulitan</th>
                                <th scope="col" class="text-end">Aksi</th>
                            </tr>
                        </x-slot:head>
                        @forelse ($cards as $card)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $card->word }}</div>
                                    <small class="text-muted">{{ $card->phonetic ?? '-' }}</small>
                                </td>
                                <td>{{ $card->meaning_id }}</td>
                                <td>
                                    <span class="badge text-bg-light border">{{ $card->level?->code ?? 'Umum' }}</span>
                                    <span class="badge text-bg-info">{{ $card->difficulty->label() }}</span>
                                </td>
                                <td class="text-end">
                                    <x-confirm-delete :action="route('learning.vocabulary.destroy', $card)" confirm="Hapus kartu kosakata ini?" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"><x-empty-state icon="bi-translate" title="Belum ada kartu vocabulary" /></td>
                            </tr>
                        @endforelse
                    </x-data-table>
                    <div class="mt-3">{{ $cards->links() }}</div>
                </x-adminlte-card>
            </div>
        </div>
    @endif
@endsection
