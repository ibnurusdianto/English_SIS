@props([
    'action',
    'method' => 'DELETE',
    'label' => 'Hapus',
    'confirm' => 'Yakin ingin menghapus data ini?',
    'buttonClass' => 'btn btn-outline-danger btn-sm',
    'icon' => 'bi-trash',
])

<form method="POST" action="{{ $action }}" data-confirm="{{ $confirm }}" class="d-inline">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif
    <button type="submit" class="{{ $buttonClass }}">
        @if ($icon)
            <i class="bi {{ $icon }} me-1" aria-hidden="true"></i>
        @endif
        <span>{{ $label }}</span>
    </button>
</form>
