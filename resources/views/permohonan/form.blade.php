<!DOCTYPE html>
<html lang="en" class="transition-colors duration-500" 
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" 
      :class="{ 'dark': darkMode }" 
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Form Kunjungan - {{ $event->nama_event }}</title>
    <link rel="icon" type="image/png" href="{{ asset('download.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputHP = document.getElementById('nomor_hp');
            if (inputHP) {
                inputHP.addEventListener('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
            }
        });
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center p-4 transition duration-500">

    <div class="w-full max-w-lg bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg">

        <!-- HEADER FORM -->
        <div class="text-center mb-6">
            <img src="{{ asset('master.png') }}" class="w-60 h-30 mx-auto mb-3" alt="Logo">

            <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">
                {{ $event->nama_event }}
            </h1>

            <p class="text-gray-600 dark:text-gray-300 text-sm mb-2">
                {{ $event->deskripsi }}
            </p>

            <!-- Dark Mode Button -->
            <button
                @click="darkMode = !darkMode"
                class="mt-3 px-3 py-1 rounded-full bg-indigo-600 hover:bg-indigo-700 text-white transition text-sm"
                x-text="darkMode ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'">
            </button>
        </div>

        {{-- SweetAlert success --}}
        @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                confirmButtonText: 'OK',
            });
        </script>
        @endif

        <form action="{{ url('/form/' . $event->slug) }}" method="POST" class="space-y-5">
            @csrf

            @php
    $fields = ['nama', 'akun_sosmed', 'nomor_hp', 'alamat', 'pekerjaan'];
    $labels = [
        'nama' => 'Nama',
        'akun_sosmed' => 'Akun Sosmed',
        'nomor_hp' => 'Nomor HP',
        'alamat' => 'Alamat',
        'pekerjaan' => 'Pekerjaan',
    ];
@endphp

@foreach ($fields as $field)
    <div>
        <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">
            {{ $labels[$field] }} <span class="text-red-500">*</span>
        </label>

        {{-- Nomor HP --}}
        @if ($field === 'nomor_hp')
            <input type="text" name="{{ $field }}" id="{{ $field }}"
                   value="{{ old($field) }}" maxlength="15" required inputmode="numeric"
                   class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 
                          focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100 @error($field) border-red-500 @enderror">

        {{-- Alamat --}}
        @elseif ($field === 'alamat')
            <textarea name="{{ $field }}" rows="3" required
                      class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 
                             focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100 @error($field) border-red-500 @enderror">{{ old($field) }}</textarea>

        {{-- Input umum --}}
        @else
            <input type="text" name="{{ $field }}" value="{{ old($field) }}" required
                   class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 
                          focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100 @error($field) border-red-500 @enderror">
        @endif

        @error($field)
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
@endforeach


            {{-- Hidden event_id --}}
            <input type="hidden" name="event_id" value="{{ $event->id }}">

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg transition">
                Kirim
            </button>
        </form>

        <p class="text-center mt-5 text-sm text-gray-500 dark:text-gray-400">
            BPR Artha Sari Sentosa
        </p>

    </div>

</body>
</html>
