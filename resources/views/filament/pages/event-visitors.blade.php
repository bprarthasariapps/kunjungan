<x-filament::page>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold">Daftar Pengunjung: {{ $record->nama_event }}</h2>

        <div>
            <a href="{{ \Filament\Resources\EventResource::getUrl('edit', ['record' => $record]) }}" class="filament-button filament-button-size-md filament-button-color-secondary">
                Edit Event
            </a>
        </div>
    </div>

    {{-- Tabel sederhana (loop) - ganti sesuai kebutuhan / bisa buat Filament Table Livewire --}}
    <div class="overflow-hidden rounded-lg border">
        <table class="w-full divide-y">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">No</th>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Nomor HP</th>
                    <th class="px-4 py-2 text-left">Pekerjaan</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Dibuat Pada</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y">
                @foreach($record->permohonans()->latest()->get() as $i => $p)
                    <tr>
                        <td class="px-4 py-2">{{ $i + 1 }}</td>
                        <td class="px-4 py-2">{{ $p->nama }}</td>
                        <td class="px-4 py-2">{{ $p->nomor_hp }}</td>
                        <td class="px-4 py-2">{{ $p->pekerjaan }}</td>
                        <td class="px-4 py-2">{{ $p->status }}</td>
                        <td class="px-4 py-2">{{ $p->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament::page>
