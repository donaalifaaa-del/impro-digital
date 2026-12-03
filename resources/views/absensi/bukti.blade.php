<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Bukti Presensi
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Detail presensi kamu
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-6 sm:p-8">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div>
                            <p class="text-sm text-gray-500">
                                Bukti presensi
                            </p>

                            <h1 class="text-2xl font-bold text-gray-800 mt-1">
                                {{ $absensi->user->name }}
                            </h1>
                        </div>

                        {{-- Status --}}
                        @if ($absensi->status === 'hadir')

                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                Hadir
                            </span>

                        @elseif ($absensi->status === 'terlambat')

                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-100 text-orange-700 text-sm font-semibold">
                                <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                                Terlambat
                            </span>

                        @elseif ($absensi->status === 'izin')

                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
                                <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                Izin
                            </span>

                        @else

                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-100 text-red-700 text-sm font-semibold">
                                <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                Tidak Hadir
                            </span>

                        @endif

                    </div>

                </div>


                {{-- Foto --}}
                <div class="px-6 sm:px-8 pb-8">

                    <div class="rounded-2xl overflow-hidden bg-gray-100 border border-gray-200">

                        @if ($absensi->foto)

                            <img
                                src="{{ asset('storage/' . $absensi->foto) }}"
                                alt="Foto presensi"
                                class="w-full max-h-[500px] object-contain bg-gray-50"
                            >

                        @else

                            <div class="h-64 flex items-center justify-center text-gray-400">
                                Tidak ada foto presensi
                            </div>

                        @endif

                    </div>

                </div>

            </div>


            {{-- Detail Presensi --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mt-6 overflow-hidden">

                <div class="p-6 border-b border-gray-100">

                    <h2 class="text-lg font-bold text-gray-800">
                        Detail Presensi
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Informasi presensi yang tersimpan
                    </p>

                </div>


                <div class="p-6">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- Tanggal --}}
                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                                Tanggal
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ \Carbon\Carbon::parse($absensi->tanggal)->translatedFormat('d F Y') }}
                            </p>

                        </div>


                        {{-- Jam Masuk --}}
                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                                Jam Masuk
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i:s') }}
                            </p>

                        </div>


                        {{-- Shift --}}
                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                                Shift
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $absensi->jadwal?->shift ?? '-' }}
                            </p>

                        </div>


                        {{-- Jam Kerja --}}
                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                                Jam Kerja
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">

                                @if ($absensi->jadwal)
                                    {{ \Carbon\Carbon::parse($absensi->jadwal->jam_mulai)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($absensi->jadwal->jam_selesai)->format('H:i') }}
                                @else
                                    -
                                @endif

                            </p>

                        </div>


                        {{-- Lokasi --}}
<div class="rounded-xl bg-gray-50 p-4 sm:col-span-2">

    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
        Lokasi Presensi
    </p>

    <div class="mt-3 rounded-xl border border-gray-200 bg-white p-4">

        <div class="flex items-start gap-4">

            <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center">
                <span class="text-xl">📍</span>
            </div>

            <div class="min-w-0">

                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                    Lokasi Magang
                </p>

                <p class="mt-1 text-base font-bold text-gray-900">
                    IMPro Digital
                </p>

                <p class="mt-1 text-sm leading-6 text-gray-600">
                    Taman Bandara Regency Blok F4, Upek-Upek, Asrikaton,
                    Kec. Pakis, Kabupaten Malang, Jawa Timur 65154
                </p>

            </div>

        </div>

        @if ($absensi->latitude && $absensi->longitude)

            <a
                href="https://www.google.com/maps?q={{ $absensi->latitude }},{{ $absensi->longitude }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-4 inline-flex items-center justify-center w-full gap-2 px-4 py-2.5 bg-gray-900 text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition"
            >
                📍 Lihat di Google Maps
            </a>

        @else

            <div class="mt-4 rounded-xl bg-gray-50 border border-gray-200 px-4 py-3">
                <p class="text-sm text-gray-500 text-center">
                    Tidak ada data lokasi untuk presensi ini.
                </p>
            </div>

        @endif

    </div>

</div>

                    </div>

                </div>

            </div>


            {{-- Tombol --}}
            <div class="flex flex-col sm:flex-row gap-3 mt-6">

                <a
                    href="{{ route('dashboard') }}"
                    class="flex-1 inline-flex items-center justify-center px-5 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition"
                >
                    ← Kembali ke Dashboard
                </a>

                <a
                    href="{{ route('absensi.index') }}"
                    class="flex-1 inline-flex items-center justify-center px-5 py-3 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition"
                >
                    Presensi
                </a>

            </div>

        </div>
    </div>

</x-app-layout>