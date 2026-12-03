<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Dashboard
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Pantau aktivitas dan presensi magang kamu.
            </p>
        </div>
    </x-slot>


    @php
        $user = Auth::user();
    @endphp


    <div class="py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- ========================================================= --}}
            {{-- PROFILE WELCOME --}}
            {{-- ========================================================= --}}

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-6">

                <div class="p-6 sm:p-8">

                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                        {{-- FOTO PROFILE --}}
                        <div class="shrink-0">

                            @if ($user->foto)

                                <img
                                    src="{{ asset('storage/' . $user->foto) }}"
                                    alt="Foto {{ $user->name }}"
                                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover border-4 border-white shadow-md ring-1 ring-gray-200"
                                >

                            @else

                                <div
                                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gray-900 text-white flex items-center justify-center text-3xl font-bold shadow-md"
                                >
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                            @endif

                        </div>


                        {{-- INFORMASI PROFILE --}}
                        <div class="flex-1 min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                                    Selamat datang, {{ $user->name }} 👋
                                </h1>

                                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    {{ ucfirst($user->peran) }}
                                </span>

                            </div>


                            <p class="text-gray-500 mt-2">
                                {{ $user->email }}
                            </p>


                            {{-- Sekolah & Jurusan --}}
                            @if ($user->asal_sekolah || $user->jurusan)

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-3 text-sm text-gray-600">

                                    @if ($user->asal_sekolah)
                                        <span>
                                            🏫 {{ $user->asal_sekolah }}
                                        </span>
                                    @endif

                                    @if ($user->jurusan)
                                        <span>
                                            🎓 {{ $user->jurusan }}
                                        </span>
                                    @endif

                                </div>

                            @endif


                            {{-- Periode Magang --}}
                            @if ($user->mulai_magang || $user->selesai_magang)

                                <div class="mt-3 text-sm text-gray-500">

                                    <span class="font-medium text-gray-700">
                                        Periode Magang:
                                    </span>

                                    @if ($user->mulai_magang)
                                        {{ $user->mulai_magang->format('d M Y') }}
                                    @else
                                        -
                                    @endif

                                    <span class="mx-1">
                                        sampai
                                    </span>

                                    @if ($user->selesai_magang)
                                        {{ $user->selesai_magang->format('d M Y') }}
                                    @else
                                        -
                                    @endif

                                </div>

                            @endif

                        </div>


                        {{-- EDIT PROFILE --}}
                        <div class="shrink-0">

                            <a
                                href="{{ route('profile.edit') }}"
                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 text-sm font-semibold hover:bg-gray-50 transition"
                            >
                                Edit Profile
                            </a>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- STATISTIK PRESENSI --}}
            {{-- ========================================================= --}}

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">


                {{-- HADIR --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-gray-500">
                                Hadir
                            </p>

                            <p class="text-3xl font-bold text-gray-900 mt-2">
                                {{ $hadir }}
                            </p>

                        </div>

                        <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                            ✓
                        </div>

                    </div>

                </div>


                {{-- TERLAMBAT --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-gray-500">
                                Terlambat
                            </p>

                            <p class="text-3xl font-bold text-gray-900 mt-2">
                                {{ $terlambat }}
                            </p>

                        </div>

                        <div class="w-11 h-11 rounded-xl bg-yellow-50 flex items-center justify-center text-yellow-600">
                            !
                        </div>

                    </div>

                </div>


                {{-- IZIN --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-gray-500">
                                Izin
                            </p>

                            <p class="text-3xl font-bold text-gray-900 mt-2">
                                {{ $izin }}
                            </p>

                        </div>

                        <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                            i
                        </div>

                    </div>

                </div>


                {{-- TIDAK HADIR --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-gray-500">
                                Tidak Hadir
                            </p>

                            <p class="text-3xl font-bold text-gray-900 mt-2">
                                {{ $tidakHadir }}
                            </p>

                        </div>

                        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-red-600">
                            ×
                        </div>

                    </div>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- STATUS PRESENSI HARI INI --}}
            {{-- ========================================================= --}}

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-6">

                <div class="px-6 py-5 border-b border-gray-100">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                        <div>

                            <h3 class="text-lg font-bold text-gray-900">
                                Status Presensi Hari Ini
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </p>

                        </div>

                    </div>

                </div>


                <div class="p-6">


                    @if ($absensiHariIni)

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                            <div class="flex items-center gap-4">

                                <div
                                    class="w-12 h-12 rounded-xl flex items-center justify-center
                                    @if ($absensiHariIni->status === 'hadir')
                                        bg-green-50 text-green-600
                                    @elseif ($absensiHariIni->status === 'terlambat')
                                        bg-yellow-50 text-yellow-600
                                    @elseif ($absensiHariIni->status === 'izin')
                                        bg-blue-50 text-blue-600
                                    @else
                                        bg-red-50 text-red-600
                                    @endif"
                                >

                                    @if ($absensiHariIni->status === 'hadir')
                                        ✓
                                    @elseif ($absensiHariIni->status === 'terlambat')
                                        !
                                    @elseif ($absensiHariIni->status === 'izin')
                                        i
                                    @else
                                        ×
                                    @endif

                                </div>


                                <div>

                                    <p class="text-sm text-gray-500">
                                        Status
                                    </p>

                                    <p class="text-lg font-bold text-gray-900">
                                        @if ($absensiHariIni->status === 'hadir')
                                            Hadir
                                        @elseif ($absensiHariIni->status === 'terlambat')
                                            Terlambat
                                        @elseif ($absensiHariIni->status === 'izin')
                                            Izin
                                        @else
                                            Tidak Hadir
                                        @endif
                                    </p>

                                </div>

                            </div>


                            <div class="grid grid-cols-2 gap-6 sm:text-right">

                                <div>

                                    <p class="text-xs text-gray-400">
                                        Jam Masuk
                                    </p>

                                    <p class="font-semibold text-gray-800 mt-1">
                                        {{ $absensiHariIni->jam_masuk }}
                                    </p>

                                </div>


                                @if ($absensiHariIni->status === 'terlambat')

                                    <div>

                                        <p class="text-xs text-gray-400">
                                            Keterlambatan
                                        </p>

                                        <p class="font-semibold text-yellow-600 mt-1">
                                            {{ $absensiHariIni->menit_terlambat }} menit
                                        </p>

                                    </div>

                                @endif

                            </div>

                        </div>


                    @else

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center">
                                    —
                                </div>

                                <div>

                                    <p class="text-sm text-gray-500">
                                        Status Hari Ini
                                    </p>

                                    <p class="text-lg font-bold text-gray-900">
                                        Belum Presensi
                                    </p>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Silakan lakukan presensi sesuai jadwal.
                                    </p>

                                </div>

                            </div>


                            <a
                                href="{{ route('absensi.index') }}"
                                class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition"
                            >
                                Presensi Sekarang
                            </a>

                        </div>

                    @endif

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- TOMBOL PRESENSI BESAR --}}
            {{-- ========================================================= --}}

            @if ($absensiHariIni)

                <div class="bg-gray-900 rounded-2xl shadow-sm overflow-hidden mb-6">

                    <div class="p-6 sm:p-8">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                            <div>

                                <p class="text-sm text-gray-400">
                                    Presensi
                                </p>

                                <h3 class="text-2xl font-bold text-white mt-1">
                                    Presensi hari ini sudah tercatat
                                </h3>

                                <p class="text-sm text-gray-400 mt-2">
                                    Kamu sudah melakukan presensi untuk hari ini.
                                </p>

                            </div>


                            <a
                                href="{{ route('absensi.bukti', $absensiHariIni) }}"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-white text-gray-900 text-sm font-bold hover:bg-gray-100 transition"
                            >
                                Lihat Bukti Presensi
                            </a>

                        </div>

                    </div>

                </div>

            @else

                <div class="bg-gray-900 rounded-2xl shadow-sm overflow-hidden mb-6">

                    <div class="p-6 sm:p-8">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                            <div>

                                <p class="text-sm text-gray-400">
                                    Kehadiran Hari Ini
                                </p>

                                <h3 class="text-2xl font-bold text-white mt-1">
                                    Jangan lupa melakukan presensi
                                </h3>

                                <p class="text-sm text-gray-400 mt-2">
                                    Pastikan kamu berada di lokasi kerja dan siapkan kamera untuk bukti presensi.
                                </p>

                            </div>


                            <a
                                href="{{ route('absensi.index') }}"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-white text-gray-900 text-sm font-bold hover:bg-gray-100 transition"
                            >
                                Presensi Sekarang
                            </a>

                        </div>

                    </div>

                </div>

            @endif



            {{-- ========================================================= --}}
            {{-- LAPORAN + RIWAYAT PRESENSI --}}
            {{-- ========================================================= --}}

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">


                {{-- LAPORAN TERBARU --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">

                        <div class="flex items-center justify-between">

                            <div>

                                <h3 class="text-lg font-bold text-gray-900">
                                    Laporan Terbaru
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Aktivitas pekerjaan terakhir.
                                </p>

                            </div>


                            <a
                                href="{{ route('laporan.index') }}"
                                class="text-sm font-semibold text-gray-700 hover:text-gray-900"
                            >
                                Lihat Semua
                            </a>

                        </div>

                    </div>


                    <div class="divide-y divide-gray-100">

                        @forelse ($laporanTerbaru as $item)

                            <div class="px-6 py-4">

                                <div class="flex items-start justify-between gap-4">

                                    <div class="min-w-0">

                                        <p class="font-semibold text-gray-900 truncate">
                                            {{ $item->judul }}
                                        </p>

                                        <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                            {{ $item->deskripsi ?: 'Tidak ada deskripsi.' }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-2">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                        </p>

                                    </div>


                                    <span
                                        class="shrink-0 px-2.5 py-1 rounded-full text-xs font-semibold
                                        @if ($item->status === 'selesai')
                                            bg-green-50 text-green-700
                                        @elseif ($item->status === 'dikerjakan')
                                            bg-blue-50 text-blue-700
                                        @else
                                            bg-gray-100 text-gray-600
                                        @endif"
                                    >
                                        @if ($item->status === 'selesai')
                                            Selesai
                                        @elseif ($item->status === 'dikerjakan')
                                            Dikerjakan
                                        @else
                                            Direncanakan
                                        @endif
                                    </span>

                                </div>

                            </div>

                        @empty

                            <div class="px-6 py-10 text-center">

                                <p class="text-gray-500">
                                    Belum ada laporan kerja.
                                </p>

                                <a
                                    href="{{ route('laporan.create') }}"
                                    class="inline-flex mt-4 px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition"
                                >
                                    Buat Laporan
                                </a>

                            </div>

                        @endforelse

                    </div>

                </div>



                {{-- RIWAYAT PRESENSI --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">

                        <div class="flex items-center justify-between">

                            <div>

                                <h3 class="text-lg font-bold text-gray-900">
                                    Riwayat Presensi
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Riwayat presensi terbaru.
                                </p>

                            </div>


                            <a
                                href="{{ route('absensi.index') }}"
                                class="text-sm font-semibold text-gray-700 hover:text-gray-900"
                            >
                                Presensi
                            </a>

                        </div>

                    </div>


                    <div class="divide-y divide-gray-100">

                        @forelse ($riwayatAbsensi as $item)

                            <div class="px-6 py-4">

                                <div class="flex items-center justify-between gap-4">

                                    <div class="flex items-center gap-3 min-w-0">

                                        <div
                                            class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0
                                            @if ($item->status === 'hadir')
                                                bg-green-50 text-green-600
                                            @elseif ($item->status === 'terlambat')
                                                bg-yellow-50 text-yellow-600
                                            @elseif ($item->status === 'izin')
                                                bg-blue-50 text-blue-600
                                            @else
                                                bg-red-50 text-red-600
                                            @endif"
                                        >

                                            @if ($item->status === 'hadir')
                                                ✓
                                            @elseif ($item->status === 'terlambat')
                                                !
                                            @elseif ($item->status === 'izin')
                                                i
                                            @else
                                                ×
                                            @endif

                                        </div>


                                        <div class="min-w-0">

                                            <p class="font-semibold text-gray-900">
                                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                            </p>

                                            <p class="text-sm text-gray-500 mt-0.5">

                                                @if ($item->jadwal)
                                                    {{ $item->jadwal->nama ?? 'Jadwal' }}
                                                @else
                                                    Jadwal
                                                @endif

                                                @if ($item->jam_masuk)
                                                    • {{ $item->jam_masuk }}
                                                @endif

                                            </p>

                                        </div>

                                    </div>


                                    <div class="text-right shrink-0">

                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold
                                            @if ($item->status === 'hadir')
                                                bg-green-50 text-green-700
                                            @elseif ($item->status === 'terlambat')
                                                bg-yellow-50 text-yellow-700
                                            @elseif ($item->status === 'izin')
                                                bg-blue-50 text-blue-700
                                            @else
                                                bg-red-50 text-red-700
                                            @endif"
                                        >

                                            @if ($item->status === 'hadir')
                                                Hadir
                                            @elseif ($item->status === 'terlambat')
                                                Terlambat
                                            @elseif ($item->status === 'izin')
                                                Izin
                                            @else
                                                Tidak Hadir
                                            @endif

                                        </span>

                                        @if ($item->status === 'terlambat')

                                            <p class="text-xs text-gray-400 mt-1">
                                                {{ $item->menit_terlambat }} menit
                                            </p>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        @empty

                            <div class="px-6 py-10 text-center">

                                <p class="text-gray-500">
                                    Belum ada riwayat presensi.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>