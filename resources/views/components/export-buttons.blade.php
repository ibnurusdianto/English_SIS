@props([
    'excelUrl',
    'pdfUrl',
])

<div class="d-flex flex-wrap gap-2" role="group" aria-label="Ekspor Laporan">
    <a href="{{ $excelUrl }}" class="btn btn-success btn-sm" data-no-loading="true">
        <i class="bi bi-file-earmark-excel me-1" aria-hidden="true"></i> Ekspor Excel
    </a>
    <a href="{{ $pdfUrl }}" class="btn btn-danger btn-sm" data-no-loading="true">
        <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Ekspor PDF
    </a>
</div>
