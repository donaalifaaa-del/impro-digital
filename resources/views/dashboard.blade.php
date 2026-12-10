<x-app-layout>

    @php
        $user = Auth::user();

        $sudahDatang = $absensiHariIni
            && $absensiHariIni->jam_masuk;

        $sudahPulang = $absensiHariIni
            && $absensiHariIni->jam_pulang;
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- WELCOME CARD --}}
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm mb-6">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                        {{-- FOTO PROFIL --}}
                        <div class="shrink-0">
                            @if ($user->foto)
                                <img
                                    src="{{ asset('storage/' . $user->foto) }}"
                                    alt="Foto {{ $user->name }}"
                                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover border-4 border-white shadow-md ring-1 ring-gray-200"
                                >
                            @else
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gray-900 text-white flex items-center justify-center text-3xl font-bold shadow-md">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        {{-- INFORMASI PROFIL --}}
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

                            @if ($user->asal_sekolah || $user->jurusan)
                                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-3 text-sm text-gray-600">

                                    @if ($user->asal_sekolah)
                                        <span>🏫 {{ $user->asal_sekolah }}</span>
                                    @endif

                                    @if ($user->jurusan)
                                        <span>🎓 {{ $user->jurusan }}</span>
                                    @endif

                                </div>
                            @endif

                            @if ($user->mulai_magang || $user->selesai_magang)
                                <div class="mt-3 text-sm text-gray-500">
                                    <span class="font-medium text-gray-700">
                                        Periode Magang:
                                    </span>

                                    {{ $user->mulai_magang?->format('d M Y') ?? '-' }}
                                    sampai
                                    {{ $user->selesai_magang?->format('d M Y') ?? '-' }}
                                </div>
                            @endif

                        </div>

                        {{-- EDIT PROFIL --}}
                        <div class="shrink-0">
                            <a
                                href="{{ route('profile.edit') }}"
                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 text-sm font-semibold hover:bg-gray-50 transition"
                            >
                                Edit Profil
                            </a>
                        </div>

                    </div>
                </div>
            </div>


            {{-- PRESENSI HARI INI --}}
            <div class="mb-6">

                <div class="mb-4">
                    <h3 class="text-xl font-bold text-gray-900">
                        Presensi Hari Ini
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- CARD PRESENSI DATANG --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">

                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-6 h-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 4v16m8-8H4"/>
                                    </svg>
                                </div>

                                <div>
                                    <h4 class="font-bold text-gray-900">
                                        Presensi Datang
                                    </h4>
                                    <p class="text-xs text-gray-500">
                                        Catat waktu kedatanganmu
                                    </p>
                                </div>

                            </div>

                            @if ($sudahDatang)
                                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                    Selesai
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 text-xs font-semibold">
                                    Belum Presensi
                                </span>
                            @endif
                        </div>

                        <div class="border-t border-gray-100 pt-5">

                            <p class="text-sm text-gray-500">
                                Jam Kedatangan
                            </p>

                            <p class="text-3xl font-bold text-gray-900 mt-1">
                                @if ($sudahDatang)
                                    {{ $absensiHariIni->jam_masuk->format('H:i') }}
                                @else
                                    --:--
                                @endif
                            </p>

                            <p class="text-sm text-gray-500 mt-2">
                                @if ($sudahDatang)
                                    Presensi kedatangan berhasil tercatat.
                                @else
                                    Kamu belum melakukan presensi datang.
                                @endif
                            </p>

                        </div>

                        @if (!$sudahDatang)
                            <a
                                href="{{ route('absensi.index') }}"
                                class="mt-5 w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition"
                            >
                                Presensi Datang
                            </a>
                        @else
                            <div class="mt-5 w-full text-center px-4 py-3 rounded-xl bg-green-50 text-green-700 text-sm font-semibold">
                                ✓ Sudah Melakukan Presensi
                            </div>
                        @endif

                    </div>


                    {{-- CARD PRESENSI PULANG --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">

                        <div class="flex items-center justify-between mb-5">

                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-6 h-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                </div>

                                <div>
                                    <h4 class="font-bold text-gray-900">
                                        Presensi Pulang
                                    </h4>
                                    <p class="text-xs text-gray-500">
                                        Catat waktu kepulanganmu
                                    </p>
                                </div>

                            </div>

                            @if ($sudahPulang)
                                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                    Selesai
                                </span>
                            @elseif ($sudahDatang)
                                <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 text-xs font-semibold">
                                    Belum Pulang
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-500 text-xs font-semibold">
                                    Menunggu
                                </span>
                            @endif

                        </div>

                        <div class="border-t border-gray-100 pt-5">

                            <p class="text-sm text-gray-500">
                                Jam Kepulangan
                            </p>

                            <p class="text-3xl font-bold text-gray-900 mt-1">
                                @if ($sudahPulang)
                                    {{ $absensiHariIni->jam_pulang->format('H:i') }}
                                @else
                                    --:--
                                @endif
                            </p>

                            <p class="text-sm text-gray-500 mt-2">
                                @if ($sudahPulang)
                                    Presensi kepulangan berhasil tercatat.
                                @elseif ($sudahDatang)
                                    Kamu sudah bisa melakukan presensi pulang.
                                @else
                                    Presensi pulang tersedia setelah presensi datang.
                                @endif
                            </p>

                        </div>

                        @if ($sudahDatang && !$sudahPulang)
                            <a
                                href="{{ route('absensi.index') }}"
                                class="mt-5 w-full inline-flex items-center justify-center px-4 py-3 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition"
                            >
                                Presensi Pulang
                            </a>
                        @elseif ($sudahPulang)
                            <div class="mt-5 w-full text-center px-4 py-3 rounded-xl bg-green-50 text-green-700 text-sm font-semibold">
                                ✓ Presensi Pulang Selesai
                            </div>
                        @else
                            <div class="mt-5 w-full text-center px-4 py-3 rounded-xl bg-gray-100 text-gray-400 text-sm font-semibold cursor-not-allowed">
                                Presensi Pulang
                            </div>
                        @endif

                    </div>

                </div>
            </div>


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

                                <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-semibold
                                    @if ($item->status === 'selesai')
                                        bg-green-50 text-green-700
                                    @elseif ($item->status === 'dikerjakan')
                                        bg-blue-50 text-blue-700
                                    @else
                                        bg-gray-100 text-gray-600
                                    @endif
                                ">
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

        </div>
    </div>

</x-app-layout>
