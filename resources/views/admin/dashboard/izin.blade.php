<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Izin Hari Ini
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar peserta magang yang mendapatkan izin hari ini
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <p class="text-sm font-semibold text-blue-600">
                        Kehadiran
                    </p>

                    <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Izin Hari Ini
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

                    <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                        ℹ
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">
                            Total Izin
                        </p>

                        <p class="mt-1 text-2xl font-extrabold text-blue-600">
                            {{ $absensiIzin->count() }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- DAFTAR --}}
            <div class="mt-6">

                @if ($absensiIzin->count())

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                        <div class="px-6 py-5 border-b border-slate-100">

                            <h2 class="font-bold text-slate-900">
                                Peserta Izin
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Data izin yang dicatat oleh admin berdasarkan informasi dari peserta.
                            </p>

                        </div>


                        <div class="divide-y divide-slate-100">

                            @foreach ($absensiIzin as $absensi)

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

                                            <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 px-3 py-1 text-xs font-semibold">
                                                ℹ Izin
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
                                ℹ
                            </div>

                            <p class="mt-4 font-semibold text-slate-700">
                                Tidak ada peserta yang izin
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Belum ada data izin yang dicatat untuk hari ini.
                            </p>

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>