<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Hadir Hari Ini
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar peserta magang yang sudah hadir hari ini
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <p class="text-sm font-semibold text-green-600">
                        Kehadiran
                    </p>

                    <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Hadir Hari Ini
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        {{ $hariIni->translatedFormat('d F Y') }}
                    </p>
                </div>

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl font-semibold text-sm hover:bg-slate-50 transition"
                >
                    ← Kembali ke Dashboard
                </a>

            </div>


            {{-- TOTAL --}}
            <div class="mt-6 bg-white border border-slate-200 rounded-2xl shadow-sm p-5">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-xl">
                        ✓
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">
                            Total Hadir
                        </p>

                        <p class="mt-1 text-2xl font-extrabold text-green-600">
                            {{ $absensiHadir->count() }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- DAFTAR --}}
            <div class="mt-6">

                @if ($absensiHadir->count())

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                        <div class="px-6 py-5 border-b border-slate-100">

                            <h2 class="font-bold text-slate-900">
                                Peserta Hadir
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Peserta yang sudah melakukan presensi dengan status hadir.
                            </p>

                        </div>


                        <div class="divide-y divide-slate-100">

                            @foreach ($absensiHadir as $absensi)

                                <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center gap-4">

                                    {{-- FOTO --}}
                                    <div class="shrink-0">

                                        @if ($absensi->user->foto)

                                            <img
                                                src="{{ asset('storage/' . $absensi->user->foto) }}"
                                                alt="{{ $absensi->user->name }}"
                                                class="w-12 h-12 rounded-xl object-cover"
                                            >

                                        @else

                                            <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                                                {{ strtoupper(substr($absensi->user->name, 0, 1)) }}
                                            </div>

                                        @endif

                                    </div>


                                    {{-- INFORMASI --}}
                                    <div class="flex-1 min-w-0">

                                        <p class="font-semibold text-slate-800">
                                            {{ $absensi->user->name }}
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $absensi->user->asal_sekolah ?: 'Sekolah belum diisi' }}
                                        </p>

                                        <div class="mt-2 flex flex-wrap gap-2">

                                            <span class="inline-flex items-center rounded-full bg-green-50 text-green-700 px-3 py-1 text-xs font-semibold">
                                                ✓ Hadir
                                            </span>

                                            <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-600 px-3 py-1 text-xs font-semibold">
                                                Jam {{ $absensi->jam_masuk }}
                                            </span>

                                            @if ($absensi->jadwal)

                                                <span class="inline-flex items-center rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold">
                                                    {{ $absensi->jadwal->shift ?? $absensi->jadwal->nama ?? 'Shift' }}
                                                </span>

                                            @endif

                                        </div>

                                    </div>


                                    {{-- DETAIL --}}
                                    <div class="shrink-0">

                                        <a
                                            href="{{ route('admin.absensi.show', $absensi) }}"
                                            class="inline-flex items-center justify-center px-4 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition"
                                        >
                                            Detail →
                                        </a>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @else

                    {{-- EMPTY STATE --}}
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">

                        <div class="px-6 py-16 text-center">

                            <div class="mx-auto w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-2xl">
                                ✓
                            </div>

                            <p class="mt-4 font-semibold text-slate-700">
                                Belum ada peserta yang hadir
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Belum ada presensi dengan status hadir hari ini.
                            </p>

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>