<!DOCTYPE html>
<html lang="en" class="transition-colors duration-500" 
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" 
      :class="{ 'dark': darkMode }" 
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Form Kunjungan</title>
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
            inputHP.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center p-4 transition duration-500">

    <div class="w-full max-w-lg bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg">

        <!-- HEADER FORM -->
        <div class="text-center mb-6">
            <img src="{{ asset('master.png') }}" class="w-60 h-30 mx-auto mb-3" alt="Logo">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">Form Kunjungan</h1>

            <!-- Dark Mode Button -->
            <button
                @click="darkMode = !darkMode"
                :class="darkMode 
                    ? 'mt-3 px-3 py-1 rounded-full bg-indigo-600 hover:bg-indigo-700 text-white transition text-sm' 
                    : 'mt-3 px-3 py-1 rounded-full bg-indigo-600 hover:bg-indigo-700 text-white transition text-sm'"
                x-text="darkMode ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'">
            </button>
        </div>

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

        <form action="/" method="POST" class="space-y-5">
            @csrf

            @foreach (['nama', 'akun_sosmed', 'nomor_hp', 'alamat', 'pekerjaan'] as $field)
                @php
                    $labels = [
                        'nama' => 'Nama',
                        'akun_sosmed' => 'Akun Sosmed',
                        'nomor_hp' => 'Nomor HP',
                        'alamat' => 'Alamat',
                        'pekerjaan' => 'Pekerjaan',
                    ];
                @endphp

                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-1">
                        {{ $labels[$field] }} <span class="text-red-500">*</span>
                    </label>

                    @if ($field === 'nomor_hp')
                        <input type="text" name="{{ $field }}" id="{{ $field }}" value="{{ old($field) }}" 
                               required maxlength="15" inputmode="numeric"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 
                                      focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100 @error($field) border-red-500 @enderror">
                    @elseif ($field === 'alamat')
                        <textarea name="{{ $field }}" rows="3" required
                                  class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 
                                         focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100 @error($field) border-red-500 @enderror">{{ old($field) }}</textarea>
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

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg transition">
                Kirim
            </button>
        </form>

    </div>

</body>
</html>
