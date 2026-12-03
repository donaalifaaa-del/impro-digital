<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Jadwal
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi jadwal kerja.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Error validasi --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4">
                    <div class="flex items-start gap-3">

                        <div class="w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                            <svg
                                class="w-5 h-5 text-red-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </div>

                        <div>
                            <p class="font-semibold text-red-800">
                                Ada kesalahan
                            </p>

                            <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>

                    </div>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                {{-- Header --}}
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">
                            <svg
                                class="w-5 h-5 text-gray-700"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                />
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-semibold text-gray-900">
                                Informasi Jadwal
                            </h3>

                            <p class="text-sm text-gray-500 mt-0.5">
                                Ubah hari, shift, atau jam kerja.
                            </p>
                        </div>

                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.jadwal.update', $jadwal) }}"
                >
                    @csrf
                    @method('PUT')

                    <div class="p-6 space-y-6">

                        {{-- Hari --}}
                        <div>
                            <label
                                for="hari"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Hari
                            </label>

                            <select
                                id="hari"
                                name="hari"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                            >
                                @foreach ([
                                    'Senin',
                                    'Selasa',
                                    'Rabu',
                                    'Kamis',
                                    'Jumat',
                                    'Sabtu',
                                    'Minggu'
                                ] as $hari)
                                    <option
                                        value="{{ $hari }}"
                                        @selected(old('hari', $jadwal->hari) === $hari)
                                    >
                                        {{ $hari }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Shift --}}
                        <div>
                            <label
                                for="shift"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Shift
                            </label>

                            <input
                                type="text"
                                id="shift"
                                name="shift"
                                value="{{ old('shift', $jadwal->shift) }}"
                                required
                                maxlength="100"
                                placeholder="Contoh: Pagi atau Siang"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                            >

                            <p class="text-xs text-gray-500 mt-2">
                                Contoh nama shift: Pagi, Siang, atau Shift 1.
                            </p>
                        </div>

                        {{-- Jam kerja --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                            {{-- Jam mulai --}}
                            <div>
                                <label
                                    for="jam_mulai"
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                >
                                    Jam Mulai
                                </label>

                                <input
                                    type="time"
                                    id="jam_mulai"
                                    name="jam_mulai"
                                    value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')) }}"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                                >

                                <p class="text-xs text-gray-500 mt-2">
                                    Jam resmi dimulainya shift.
                                </p>
                            </div>

                            {{-- Jam selesai --}}
                            <div>
                                <label
                                    for="jam_selesai"
                                    class="block text-sm font-semibold text-gray-700 mb-2"
                                >
                                    Jam Selesai
                                </label>

                                <input
                                    type="time"
                                    id="jam_selesai"
                                    name="jam_selesai"
                                    value="{{ old('jam_selesai', \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')) }}"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                                >

                                <p class="text-xs text-gray-500 mt-2">
                                    Jam berakhirnya shift.
                                </p>
                            </div>

                        </div>

                        {{-- Informasi waktu presensi --}}
                        @php
                            $jamBuka = \Carbon\Carbon::parse($jadwal->jam_mulai)
                                ->subHour()
                                ->format('H:i');
                        @endphp

                        <div class="rounded-2xl bg-blue-50 border border-blue-100 p-4">
                            <div class="flex gap-3">

                                <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                                    <svg
                                        class="w-5 h-5 text-blue-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000 18z"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <p class="font-semibold text-blue-900 text-sm">
                                        Waktu buka presensi saat ini
                                    </p>

                                    <p class="text-sm text-blue-700 mt-1">
                                        Presensi dibuka otomatis pada
                                        <strong>{{ $jamBuka }}</strong>,
                                        yaitu 1 jam sebelum jam mulai.
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- Peringatan --}}
                        <div class="rounded-2xl bg-amber-50 border border-amber-100 p-4">
                            <div class="flex gap-3">

                                <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                                    <svg
                                        class="w-5 h-5 text-amber-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 9v2m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 3h15.58a2 2 0 001.74-3l-7.82-14a2 2 0 00-3.48 0z"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <p class="font-semibold text-amber-900 text-sm">
                                        Perhatian
                                    </p>

                                    <p class="text-sm text-amber-700 mt-1">
                                        Perubahan jadwal akan memengaruhi waktu buka
                                        dan perhitungan keterlambatan pada sistem presensi.
                                    </p>
                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                        <a
                            href="{{ route('admin.jadwal.index') }}"
                            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-700 text-sm font-semibold hover:bg-gray-100 transition"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition"
                        >
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>