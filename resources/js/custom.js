
(function () {
    'use strict';

    function initDoubleSubmitGuard() {
        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;
            if ((form.method || 'get').toLowerCase() === 'get') return;
            if (form.dataset.noLoading === 'true') return;

            const confirmMessage = form.dataset.confirm;
            if (confirmMessage && !window.confirm(confirmMessage)) {
                event.preventDefault();
                return;
            }

            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            const submitBtn = event.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn) {
                form.dataset.submitting = 'true';
                if (submitBtn.tagName === 'BUTTON') {
                    submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...';
                }
                submitBtn.disabled = true;

                window.setTimeout(function () {
                    form.dataset.submitting = 'false';
                    submitBtn.disabled = false;
                    if (submitBtn.dataset.originalHtml) {
                        submitBtn.innerHTML = submitBtn.dataset.originalHtml;
                    }
                }, 8000);
            }
        });
    }

    function initSingleAudioPlayer() {
        const players = Array.from(document.querySelectorAll('audio[data-single-audio]'));
        if (players.length === 0) return;

        players.forEach(function (audio) {
            const container = audio.closest('[data-audio-wrapper]');
            const statusBadge = container ? container.querySelector('[data-audio-status]') : null;

            audio.addEventListener('play', function () {
                players.forEach(function (other) {
                    if (other !== audio && !other.paused) {
                        other.pause();
                    }
                });
                if (statusBadge) {
                    statusBadge.textContent = 'Sedang diputar';
                    statusBadge.classList.remove('d-none');
                }
            });

            audio.addEventListener('pause', function () {
                if (statusBadge && !audio.ended) {
                    statusBadge.textContent = 'Dijeda';
                }
            });

            audio.addEventListener('ended', function () {
                if (statusBadge) {
                    statusBadge.classList.add('d-none');
                }
            });
        });

        document.querySelectorAll('[data-audio-seek]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const wrapper = btn.closest('[data-audio-wrapper]');
                const audio = wrapper ? wrapper.querySelector('audio') : null;
                if (!audio) return;
                const delta = parseFloat(btn.getAttribute('data-audio-seek') || '0');
                audio.currentTime = Math.max(0, (audio.currentTime || 0) + delta);
            });
        });

        document.querySelectorAll('[data-audio-replay]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const wrapper = btn.closest('[data-audio-wrapper]');
                const audio = wrapper ? wrapper.querySelector('audio') : null;
                if (!audio) return;
                audio.currentTime = 0;
                audio.play().catch(function () {});
            });
        });
    }

    function initResponsiveChartDefaults() {
        if (typeof window.Chart === 'undefined') return;
        if (window.innerWidth < 768) {
            window.Chart.defaults.plugins.legend.position = 'bottom';
            window.Chart.defaults.plugins.legend.labels.boxWidth = 12;
        }
    }

    function ready(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    }

    ready(function () {
        initDoubleSubmitGuard();
        initSingleAudioPlayer();
        initResponsiveChartDefaults();
    });
})();
