<div aria-live="polite" aria-atomic="true">
    @if (session('success'))
        <x-adminlte-alert theme="success" title="Berhasil" dismissable>
            {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if (session('info'))
        <x-adminlte-alert theme="info" title="Informasi" dismissable>
            {{ session('info') }}
        </x-adminlte-alert>
    @endif

    @if (session('warning'))
        <x-adminlte-alert theme="warning" title="Perhatian" dismissable>
            {{ session('warning') }}
        </x-adminlte-alert>
    @endif

    @if (session('error'))
        <x-adminlte-alert theme="danger" title="Gagal Diproses" dismissable>
            {{ session('error') }}
        </x-adminlte-alert>
    @endif

    @if ($errors->any())
        <x-adminlte-alert theme="danger" title="Periksa Kembali Isian Formulir" dismissable>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-adminlte-alert>
    @endif
</div>
