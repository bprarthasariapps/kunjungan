<x-filament::page>
    <h1>Detail Permohonan</h1>

    <p><strong>ID:</strong> {{ $record->id }}</p>
    <p><strong>NIK:</strong> {{ $record->nik }}</p>
    <p><strong>Nama Debitur:</strong> {{ $record->nama_debitur }}</p>

    @if ($record->lampiran)
        <p><strong>Lampiran:</strong></p>
        <img src="{{ asset('storage/' . $record->lampiran) }}" alt="Lampiran" class="max-w-lg" />
    @else
        <p>Tidak ada lampiran.</p>
    @endif

    <x-filament::button href="{{ url()->previous() }}">
        Kembali
    </x-filament::button>
</x-filament::page>
