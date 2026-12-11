@extends('adminlte::page')

@section('title', 'Kelola Course')

@section('content_header')
    <x-page-header
        :title="$course->title"
        :subtitle="'Kelas: ' . $course->classroom->name . ' (' . $course->classroom->level->code . ')'"
        :breadcrumbs="[['label' => 'Course', 'url' => route('learning.courses.index')], ['label' => $course->title]]"
        :backUrl="route('learning.courses.index')"
    >
        <x-slot:actions>
            @feature('course_discussions')
                <a href="{{ route('learning.discussions.index', $course) }}" class="btn btn-outline-info btn-sm">
                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i> Forum Diskusi
                </a>
            @endfeature
            <a href="{{ route('learning.courses.edit', $course) }}" class="btn btn-outline-primary btn-sm">Ubah Info Course</a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <ul class="nav nav-tabs nav-tabs-scrollable mb-3" id="courseTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-modules" type="button" role="tab" aria-selected="true">
                Modul &amp; Materi ({{ $course->modules->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-questions" type="button" role="tab" aria-selected="false">
                Bank Soal ({{ $course->questions->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-quizzes" type="button" role="tab" aria-selected="false">
                Kuis ({{ $course->quizzes->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-assignments" type="button" role="tab" aria-selected="false">
                Tugas ({{ $course->assignments->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-modules" role="tabpanel">
            <x-adminlte-card title="Tambah Modul Baru" theme="success" outline class="mb-3">
                <form method="POST" action="{{ route('learning.modules.store', $course) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-12 col-md-4">
                        <label for="mod_title" class="form-label form-label-sm">Judul Modul <span class="text-danger">*</span></label>
                        <input type="text" id="mod_title" name="title" class="form-control form-control-sm" placeholder="Contoh: Unit 1 - Greetings" required>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="mod_desc" class="form-label form-label-sm">Deskripsi Singkat</label>
                        <input type="text" id="mod_desc" name="description" class="form-control form-control-sm">
                    </div>
                    <div class="col-4 col-md-1">
                        <label for="mod_sort" class="form-label form-label-sm">Urutan</label>
                        <input type="number" id="mod_sort" name="sort_order" value="{{ $course->modules->count() + 1 }}" min="1" class="form-control form-control-sm">
                    </div>
                    <div class="col-8 col-md-2">
                        <button type="submit" class="btn btn-success btn-sm w-100">Tambah Modul</button>
                    </div>
                </form>
            </x-adminlte-card>

            @forelse ($course->modules as $module)
                <x-adminlte-card :title="'Modul ' . $module->sort_order . ': ' . $module->title" theme="primary" outline class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <small class="text-muted">{{ $module->description ?? 'Tidak ada deskripsi.' }}</small>
                        <x-confirm-delete
                            :action="route('learning.modules.destroy', $module)"
                            label="Hapus Modul"
                            confirm="Hapus modul beserta seluruh materinya?"
                        />
                    </div>

                    @if ($module->materials->isNotEmpty())
                        <div class="list-group mb-3">
                            @foreach ($module->materials as $material)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                        <div class="flex-grow-1 min-w-0">
                                            <span class="badge text-bg-light border me-1">#{{ $material->sort_order }}</span>
                                            <span class="badge text-bg-{{ $material->type->badgeClass() }} me-1">{{ $material->type->label() }}</span>
                                            <strong>{{ $material->title }}</strong>
                                            @if ($material->external_url)
                                                <div class="text-break mt-1"><a href="{{ $material->external_url }}" target="_blank" rel="noopener">{{ $material->external_url }}</a></div>
                                            @endif
                                            @if ($material->attachment_path)
                                                <div class="mt-2">
                                                    <a href="{{ route('learning.files.material-attachment', $material) }}" class="btn btn-sm btn-outline-secondary" data-no-loading="true">
                                                        <i class="bi bi-paperclip me-1" aria-hidden="true"></i> {{ $material->attachment_name ?? 'Unduh Lampiran' }}
                                                    </a>
                                                </div>
                                            @endif
                                            @if ($material->audio_path)
                                                <x-audio-player :src="route('learning.files.material-audio', $material)" :title="$material->audio_name ?? 'Audio Materi'" />
                                            @endif
                                            @feature('rich_media_uploads')
                                                @if ($material->video_url)
                                                    <div class="small mt-1"><span class="badge text-bg-danger me-1">Video YouTube</span> {{ $material->video_url }}</div>
                                                @endif
                                            @endfeature
                                        </div>
                                        <div class="table-actions">
                                            <a href="{{ route('learning.materials.edit', $material) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                            <x-confirm-delete :action="route('learning.materials.destroy', $material)" confirm="Hapus materi ini?" />
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <details class="border rounded p-3 bg-body-tertiary">
                        <summary class="fw-semibold" style="cursor: pointer;">+ Tambah Materi ke Modul &ldquo;{{ $module->title }}&rdquo;</summary>
                        <form method="POST" action="{{ route('learning.materials.store', $module) }}" enctype="multipart/form-data" class="mt-3">
                            @csrf
                            <div class="row g-2">
                                <div class="col-12 col-md-5">
                                    <label for="mat_title_{{ $module->id }}" class="form-label form-label-sm">Judul Materi <span class="text-danger">*</span></label>
                                    <input type="text" id="mat_title_{{ $module->id }}" name="title" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="mat_type_{{ $module->id }}" class="form-label form-label-sm">Tipe <span class="text-danger">*</span></label>
                                    <select id="mat_type_{{ $module->id }}" name="type" class="form-select form-select-sm" required>
                                        @foreach ($materialTypes as $type)
                                            <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-3 col-md-2">
                                    <label for="mat_sort_{{ $module->id }}" class="form-label form-label-sm">Urutan</label>
                                    <input type="number" id="mat_sort_{{ $module->id }}" name="sort_order" value="{{ $module->materials->count() + 1 }}" min="1" class="form-control form-control-sm">
                                </div>
                                <div class="col-3 col-md-2">
                                    <label for="mat_dur_{{ $module->id }}" class="form-label form-label-sm">Durasi (mnt)</label>
                                    <input type="number" id="mat_dur_{{ $module->id }}" name="duration_minutes" min="1" class="form-control form-control-sm">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="mat_url_{{ $module->id }}" class="form-label form-label-sm">Tautan Eksternal (Opsional)</label>
                                    <input type="url" id="mat_url_{{ $module->id }}" name="external_url" class="form-control form-control-sm" placeholder="https://...">
                                </div>
                                @feature('rich_media_uploads')
                                    <div class="col-12 col-md-6">
                                        <label for="mat_vid_{{ $module->id }}" class="form-label form-label-sm">Tautan Video YouTube Unlisted (Opsional)</label>
                                        <input type="url" id="mat_vid_{{ $module->id }}" name="video_url" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=...">
                                    </div>
                                @endfeature
                                <div class="col-12 col-md-3">
                                    <label for="mat_att_{{ $module->id }}" class="form-label form-label-sm">Lampiran (PDF/DOC/Gambar)</label>
                                    <input type="file" id="mat_att_{{ $module->id }}" name="attachment" class="form-control form-control-sm">
                                </div>
                                <div class="col-12 col-md-3">
                                    <label for="mat_aud_{{ $module->id }}" class="form-label form-label-sm">Audio Listening (MP3/WAV)</label>
                                    <input type="file" id="mat_aud_{{ $module->id }}" name="audio" accept=".mp3,.wav,.ogg,.m4a,.aac" class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <x-adminlte-editor
                                        :id="'editor-module-' . $module->id"
                                        name="content"
                                        label="Konten Teks (Rich Editor)"
                                        placeholder="Tulis materi pembelajaran di sini..."
                                    />
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm mt-2">Simpan Materi</button>
                        </form>
                    </details>
                </x-adminlte-card>
            @empty
                <x-adminlte-alert theme="info" title="Belum Ada Modul">
                    Tambahkan modul pertama di atas untuk mulai menyusun materi belajar.
                </x-adminlte-alert>
            @endforelse
        </div>

        <div class="tab-pane fade" id="tab-questions" role="tabpanel">
            <x-adminlte-card title="Tambah Soal ke Bank Soal" theme="success" outline class="mb-3">
                <form method="POST" action="{{ route('learning.questions.store', $course) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <label for="qb_type" class="form-label form-label-sm">Tipe Soal <span class="text-danger">*</span></label>
                            <select id="qb_type" name="question_type" class="form-select form-select-sm" required>
                                @foreach ($questionTypes as $type)
                                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="qb_skill" class="form-label form-label-sm">Tag Skill <span class="text-danger">*</span></label>
                            <select id="qb_skill" name="skill" class="form-select form-select-sm" required>
                                @foreach ($skills as $skill)
                                    <option value="{{ $skill->value }}">{{ $skill->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="qb_diff" class="form-label form-label-sm">Kesulitan <span class="text-danger">*</span></label>
                            <select id="qb_diff" name="difficulty" class="form-select form-select-sm" required>
                                @foreach ($difficulties as $diff)
                                    <option value="{{ $diff->value }}">{{ $diff->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="qb_points" class="form-label form-label-sm">Poin <span class="text-danger">*</span></label>
                            <input type="number" id="qb_points" step="0.5" name="points" value="10" min="1" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label for="qb_text" class="form-label form-label-sm">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea id="qb_text" name="question_text" rows="2" class="form-control form-control-sm" required></textarea>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="qb_opt_a" class="form-label form-label-sm">Opsi A (PG)</label>
                            <input type="text" id="qb_opt_a" name="options[A]" class="form-control form-control-sm">
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="qb_opt_b" class="form-label form-label-sm">Opsi B (PG)</label>
                            <input type="text" id="qb_opt_b" name="options[B]" class="form-control form-control-sm">
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="qb_opt_c" class="form-label form-label-sm">Opsi C (PG)</label>
                            <input type="text" id="qb_opt_c" name="options[C]" class="form-control form-control-sm">
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="qb_opt_d" class="form-label form-label-sm">Opsi D (PG)</label>
                            <input type="text" id="qb_opt_d" name="options[D]" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="qb_ans" class="form-label form-label-sm">Jawaban Benar <span class="text-danger">*</span></label>
                            <input type="text" id="qb_ans" name="correct_answer" class="form-control form-control-sm" placeholder="Contoh: A / true / went" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="qb_audio" class="form-label form-label-sm">Audio Listening Soal (Opsional)</label>
                            <input type="file" id="qb_audio" name="audio" accept=".mp3,.wav,.ogg,.m4a,.aac" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="qb_exp" class="form-label form-label-sm">Pembahasan (Opsional)</label>
                            <input type="text" id="qb_exp" name="explanation" class="form-control form-control-sm">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm mt-3">Simpan Soal</button>
                </form>
            </x-adminlte-card>

            <x-adminlte-card title="Daftar Bank Soal" theme="primary" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Skill</th>
                            <th scope="col" class="d-none d-md-table-cell">Tipe</th>
                            <th scope="col">Pertanyaan</th>
                            <th scope="col">Kunci</th>
                            <th scope="col" class="d-none d-sm-table-cell">Poin</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($course->questions as $question)
                        <tr>
                            <td><span class="badge text-bg-{{ $question->skill->badgeClass() }}">{{ $question->skill->label() }}</span></td>
                            <td class="d-none d-md-table-cell">{{ $question->question_type->label() }}</td>
                            <td>
                                <div>{{ $question->question_text }}</div>
                                @if ($question->audio_path)
                                    <x-audio-player :src="route('learning.files.question-audio', $question)" :title="$question->audio_name ?? 'Audio Soal'" />
                                @endif
                            </td>
                            <td><code>{{ $question->correct_answer }}</code></td>
                            <td class="d-none d-sm-table-cell">{{ number_format((float) $question->points, 0) }}</td>
                            <td class="text-end">
                                <div class="table-actions">
                                    <x-confirm-delete :action="route('learning.questions.destroy', $question)" confirm="Hapus soal ini?" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-empty-state title="Belum ada soal di bank soal" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>

        <div class="tab-pane fade" id="tab-quizzes" role="tabpanel">
            <x-adminlte-card title="Buat Kuis Baru" theme="success" outline class="mb-3">
                @if ($course->questions->isEmpty())
                    <p class="text-muted mb-0">Tambahkan minimal 1 soal pada tab Bank Soal terlebih dahulu sebelum membuat kuis.</p>
                @else
                    <form method="POST" action="{{ route('learning.quizzes.store', $course) }}">
                        @csrf
                        <div class="row g-2">
                            <div class="col-12 col-md-5">
                                <label for="qz_title" class="form-label form-label-sm">Judul Kuis <span class="text-danger">*</span></label>
                                <input type="text" id="qz_title" name="title" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="qz_mod" class="form-label form-label-sm">Modul (Opsional)</label>
                                <select id="qz_mod" name="module_id" class="form-select form-select-sm">
                                    <option value="">Umum Course</option>
                                    @foreach ($course->modules as $mod)
                                        <option value="{{ $mod->id }}">{{ $mod->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <label for="qz_dur" class="form-label form-label-sm">Durasi (mnt) <span class="text-danger">*</span></label>
                                <input type="number" id="qz_dur" name="duration_minutes" value="30" min="1" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6 col-md-2">
                                <label for="qz_att" class="form-label form-label-sm">Maks Coba <span class="text-danger">*</span></label>
                                <input type="number" id="qz_att" name="max_attempts" value="2" min="1" max="20" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="qz_kkm" class="form-label form-label-sm">KKM (%) <span class="text-danger">*</span></label>
                                <input type="number" id="qz_kkm" name="passing_score" value="70" min="0" max="100" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-12 col-md-9">
                                <label for="qz_desc" class="form-label form-label-sm">Deskripsi</label>
                                <input type="text" id="qz_desc" name="description" class="form-control form-control-sm">
                            </div>
                            <div class="col-12 mt-2">
                                <span class="form-label form-label-sm fw-semibold d-block">Pilih Soal dari Bank Soal:</span>
                                <div class="border rounded p-2" style="max-height: 220px; overflow-y: auto;">
                                    @foreach ($course->questions as $question)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="question_ids[]" value="{{ $question->id }}" id="q-sel-{{ $question->id }}">
                                            <label class="form-check-label small" for="q-sel-{{ $question->id }}">
                                                <span class="badge text-bg-{{ $question->skill->badgeClass() }}">{{ $question->skill->label() }}</span>
                                                {{ \Illuminate\Support\Str::limit($question->question_text, 90) }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm mt-3">Simpan Kuis</button>
                    </form>
                @endif
            </x-adminlte-card>

            <x-adminlte-card title="Daftar Kuis" theme="primary" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Judul Kuis</th>
                            <th scope="col">Durasi</th>
                            <th scope="col" class="d-none d-md-table-cell">Percobaan</th>
                            <th scope="col" class="d-none d-sm-table-cell">Soal</th>
                            <th scope="col" class="d-none d-md-table-cell">Pengerjaan</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($course->quizzes as $quiz)
                        <tr>
                            <td class="fw-semibold">{{ $quiz->title }}</td>
                            <td>{{ $quiz->duration_minutes }} menit</td>
                            <td class="d-none d-md-table-cell">{{ $quiz->max_attempts }}x</td>
                            <td class="d-none d-sm-table-cell">{{ $quiz->questions_count }}</td>
                            <td class="d-none d-md-table-cell">{{ $quiz->attempts_count }}</td>
                            <td class="text-end">
                                <div class="table-actions">
                                    <a href="{{ route('learning.quizzes.show', $quiz) }}" class="btn btn-sm btn-outline-info">Hasil</a>
                                    <x-confirm-delete :action="route('learning.quizzes.destroy', $quiz)" confirm="Hapus kuis ini?" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-empty-state title="Belum ada kuis" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>

        <div class="tab-pane fade" id="tab-assignments" role="tabpanel">
            <x-adminlte-card title="Buat Tugas Baru" theme="success" outline class="mb-3">
                <form method="POST" action="{{ route('learning.assignments.store', $course) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-2">
                        <div class="col-12 col-md-5">
                            <label for="asg_title" class="form-label form-label-sm">Judul Tugas <span class="text-danger">*</span></label>
                            <input type="text" id="asg_title" name="title" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="asg_skill" class="form-label form-label-sm">Tag Skill <span class="text-danger">*</span></label>
                            <select id="asg_skill" name="skill" class="form-select form-select-sm" required>
                                @foreach ($skills as $skill)
                                    <option value="{{ $skill->value }}">{{ $skill->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="asg_max" class="form-label form-label-sm">Skor Maks <span class="text-danger">*</span></label>
                            <input type="number" id="asg_max" name="max_score" value="100" min="1" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12 col-md-2">
                            <label for="asg_due" class="form-label form-label-sm">Tenggat (Opsional)</label>
                            <input type="datetime-local" id="asg_due" name="due_at" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-md-8">
                            <label for="asg_inst" class="form-label form-label-sm">Instruksi Tugas</label>
                            <textarea id="asg_inst" name="instructions" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="asg_att" class="form-label form-label-sm">Lampiran Soal/Contoh (Opsional)</label>
                            <input type="file" id="asg_att" name="attachment" class="form-control form-control-sm">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm mt-3">Simpan Tugas</button>
                </form>
            </x-adminlte-card>

            <x-adminlte-card title="Daftar Tugas" theme="primary" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Skill</th>
                            <th scope="col">Judul Tugas</th>
                            <th scope="col" class="d-none d-md-table-cell">Tenggat</th>
                            <th scope="col">Pengumpulan</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($course->assignments as $assignment)
                        <tr>
                            <td><span class="badge text-bg-{{ $assignment->skill->badgeClass() }}">{{ $assignment->skill->label() }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $assignment->title }}</div>
                                <small class="text-muted d-md-none">{{ $assignment->due_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? 'Tanpa tenggat' }}</small>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $assignment->due_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? 'Tidak ada' }}</td>
                            <td>{{ $assignment->submissions_count }} jawaban</td>
                            <td class="text-end">
                                <div class="table-actions">
                                    <a href="{{ route('learning.assignments.submissions', $assignment) }}" class="btn btn-sm btn-primary">Periksa &amp; Nilai</a>
                                    <x-confirm-delete :action="route('learning.assignments.destroy', $assignment)" confirm="Hapus tugas ini?" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state title="Belum ada tugas" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
