@props([
    'src',
    'title' => 'Audio Listening',
])

<div class="audio-player-card my-2" data-audio-wrapper>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <i class="bi bi-headphones text-primary fs-5" aria-hidden="true"></i>
            <span class="fw-semibold text-truncate">{{ $title }}</span>
        </div>
        <span class="badge text-bg-primary d-none" data-audio-status>Sedang diputar</span>
    </div>

    <audio controls preload="metadata" controlsList="nodownload" data-single-audio aria-label="{{ $title }}">
        <source src="{{ $src }}">
        Browser Anda tidak mendukung pemutar audio HTML5.
    </audio>

    <div class="d-flex flex-wrap gap-2 mt-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-audio-seek="-5" aria-label="Mundur 5 detik">
            <i class="bi bi-skip-backward me-1" aria-hidden="true"></i> -5 dtk
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-audio-seek="5" aria-label="Maju 5 detik">
            <i class="bi bi-skip-forward me-1" aria-hidden="true"></i> +5 dtk
        </button>
        <button type="button" class="btn btn-outline-primary btn-sm" data-audio-replay aria-label="Putar ulang dari awal">
            <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i> Ulangi
        </button>
    </div>
</div>
