<x-app-layout>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Presensi Magang
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Lakukan presensi dengan foto dan lokasi GPS.
                </p>
            </div>


            {{-- INFORMASI PRESENSI --}}
            <div class="bg-white shadow-sm rounded-xl p-6 mb-6">

                <h2 class="text-lg font-semibold text-gray-800 mb-4">
                    Informasi Presensi
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">
                            Waktu Sekarang
                        </p>

                        <p
                            id="waktu-sekarang"
                            class="text-lg font-semibold text-gray-800 mt-1"
                        >
                            Memuat...
                        </p>
                    </div>


                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">
                            Status
                        </p>

                        <p
                            id="status-absensi"
                            class="text-lg font-semibold text-indigo-600 mt-1"
                        >
                            @if ($absensiJadwalAktif)
                                Sudah melakukan presensi
                            @elseif ($jadwalAktif)
                                Silakan lakukan presensi
                            @else
                                Belum ada jadwal aktif
                            @endif
                        </p>
                    </div>

                </div>
            </div>


            {{-- SUDAH PRESENSI --}}
            @if ($absensiJadwalAktif)

                <div class="bg-green-50 border border-green-200 rounded-xl p-6">

                    <div class="flex items-start gap-3">

                        <div class="text-green-600 text-2xl">
                            ✓
                        </div>

                        <div>
                            <h2 class="font-semibold text-green-800 text-lg">
                                Kamu sudah melakukan presensi
                            </h2>

                            <p class="text-sm text-green-700 mt-1">
                                Presensi untuk shift ini sudah tercatat.
                            </p>
                        </div>

                    </div>


                    <div class="mt-5 bg-white rounded-lg border border-green-100 p-5">

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                            <div>
                                <p class="text-xs text-gray-500">
                                    Shift
                                </p>

                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $absensiJadwalAktif->jadwal->shift ?? '-' }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500">
                                    Jam Masuk
                                </p>

                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $absensiJadwalAktif->jam_masuk }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500">
                                    Status
                                </p>

                                @if ($absensiJadwalAktif->status === 'hadir')

                                    <span class="inline-flex mt-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Hadir
                                    </span>

                                @elseif ($absensiJadwalAktif->status === 'terlambat')

                                    <span class="inline-flex mt-1 px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Terlambat
                                    </span>

                                @elseif ($absensiJadwalAktif->status === 'izin')

                                    <span class="inline-flex mt-1 px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                        Izin
                                    </span>

                                @elseif ($absensiJadwalAktif->status === 'tidak_hadir')

                                    <span class="inline-flex mt-1 px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">
                                        Tidak Hadir
                                    </span>

                                @endif
                            </div>

                        </div>


                        <a
                            href="{{ route('absensi.bukti', $absensiJadwalAktif->id) }}"
                            class="inline-block mt-5 px-5 py-3 bg-indigo-600 !text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition"
                        >
                            Lihat Bukti Presensi →
                        </a>

                    </div>

                    
{{-- PANEL PRESENSI PULANG --}}
<div class="mt-6 bg-white border border-gray-200 rounded-xl p-6">

    <h2 class="text-lg font-bold text-gray-800">
        Presensi Pulang
    </h2>

    <p class="text-sm text-gray-500 mt-1">
        Lakukan verifikasi foto dan lokasi saat meninggalkan tempat magang.
    </p>

    
@if ($absensiJadwalAktif->jam_pulang)

    <div class="mt-5 bg-green-50 border border-green-200 rounded-lg p-5">

        <p class="font-semibold text-green-800">
            Presensi pulang sudah tercatat.
        </p>

        <p class="text-sm text-green-700 mt-2">
            Jam pulang:
            {{ $absensiJadwalAktif->jam_pulang->format('H:i:s') }}
        </p>

        <p class="text-sm text-green-700 mt-1">
            Alasan:
            {{ $absensiJadwalAktif->alasan_pulang }}
        </p>

        <p class="text-sm text-green-700 mt-1">
            Status:
            {{ ucfirst(str_replace('_', ' ', $absensiJadwalAktif->status_pulang)) }}
        </p>

    </div>

    {{-- HASIL VERIFIKASI ADMIN --}}
    <div class="mt-4 rounded-xl border p-5">

        @if ($absensiJadwalAktif->status_verifikasi_pulang === 'menunggu')

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">

                <span class="inline-flex px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                    Menunggu Verifikasi
                </span>

                <h3 class="font-semibold text-yellow-800 mt-3">
                    Presensi pulang sedang diperiksa.
                </h3>

                <p class="text-sm text-yellow-700 mt-1">
                    Silakan menunggu admin memeriksa alasan kepulangan kamu.
                </p>

            </div>

        @elseif ($absensiJadwalAktif->status_verifikasi_pulang === 'disetujui')

            <div class="bg-green-50 border border-green-200 rounded-lg p-4">

                <span class="inline-flex px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                    ✓ Disetujui
                </span>

                <h3 class="font-semibold text-green-800 mt-3">
                    Kepulangan kamu telah disetujui!
                </h3>

                <p class="text-sm text-green-700 mt-1">
                    Admin telah menyetujui alasan kepulangan kamu.
                </p>

            </div>

        @elseif ($absensiJadwalAktif->status_verifikasi_pulang === 'ditolak')

            <div class="bg-red-50 border border-red-200 rounded-lg p-4">

                <span class="inline-flex px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                    ✕ Ditolak
                </span>

                <h3 class="font-semibold text-red-800 mt-3">
                    Kepulangan belum disetujui.
                </h3>

                <p class="text-sm text-red-700 mt-1">
                    Admin belum menyetujui alasan kepulangan kamu.
                </p>

            </div>

        @endif

        {{-- CATATAN ADMIN --}}
        @if ($absensiJadwalAktif->status_verifikasi_pulang === 'disetujui'
            || $absensiJadwalAktif->status_verifikasi_pulang === 'ditolak')

            <div class="mt-4 bg-gray-50 rounded-lg p-4">

                <p class="text-xs font-semibold text-gray-500 uppercase">
                    Catatan dari Admin
                </p>

                <p class="text-sm text-gray-800 mt-2 whitespace-pre-line">
                    {{ $absensiJadwalAktif->catatan_verifikasi_pulang ?: 'Tidak ada catatan dari admin.' }}
                </p>

                @if ($absensiJadwalAktif->diverifikasi_pulang_pada)

                    <p class="text-xs text-gray-500 mt-3">
                        Waktu verifikasi:
                        {{ \Carbon\Carbon::parse($absensiJadwalAktif->diverifikasi_pulang_pada)->format('d-m-Y H:i:s') }}
                    </p>

                @endif

            </div>

        @endif

    </div>


    @else

        <div class="mt-5">

            {{-- KAMERA PULANG --}}
            <div class="text-sm font-semibold text-gray-700 mb-2">
                Foto Verifikasi Pulang
            </div>

            <div class="flex justify-center">
                <div class="w-[300px] h-[225px] rounded-xl overflow-hidden bg-gray-900">

                    <video
                        id="kamera-pulang"
                        autoplay
                        playsinline
                        class="w-full h-full object-cover"
                    ></video>

                </div>
            </div>

            {{-- PREVIEW FOTO --}}
            <div id="preview-pulang-container" class="hidden mt-4">

                <p class="text-sm font-semibold text-gray-700 mb-2">
                    Preview Foto Pulang
                </p>

                <div class="flex justify-center">
                    <div class="w-[300px] h-[225px] rounded-xl overflow-hidden bg-gray-900">
                        <img
                            id="preview-pulang"
                            alt="Preview foto pulang"
                            class="w-full h-full object-cover"
                        >
                    </div>
                </div>

            </div>

            {{-- TOMBOL KAMERA --}}
            <div class="flex flex-wrap gap-3 mt-5">

                <button
                    type="button"
                    id="mulai-kamera-pulang"
                    class="px-5 py-3 bg-blue-600 !text-white rounded-lg font-semibold hover:bg-blue-700"
                >
                    Mulai Kamera
                </button>

                <button
                    type="button"
                    id="ambil-foto-pulang"
                    class="hidden px-5 py-3 bg-green-600 !text-white rounded-lg font-semibold"
                >
                    Ambil Foto
                </button>

                <button
                    type="button"
                    id="foto-ulang-pulang"
                    class="hidden px-5 py-3 bg-gray-600 !text-white rounded-lg font-semibold"
                >
                    Foto Ulang
                </button>

            </div>

            <p id="pesan-kamera-pulang" class="mt-3 text-sm text-gray-500"></p>

            {{-- LOKASI PULANG --}}
            <div class="mt-7 border-t pt-6">

                <h3 class="font-semibold text-gray-800">
                    Verifikasi Lokasi Pulang
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Pastikan lokasi GPS aktif saat melakukan presensi pulang.
                </p>

                <button
                    type="button"
                    id="ambil-lokasi-pulang"
                    class="mt-4 w-full px-5 py-3 bg-indigo-600 !text-white rounded-lg font-semibold hover:bg-indigo-700"
                >
                    Ambil Lokasi Pulang
                </button>

                <p id="pesan-lokasi-pulang" class="mt-3 text-sm text-gray-500"></p>

            </div>

            {{-- ALASAN PULANG --}}
            <div
    id="panel-presensi-pulang"
    data-url="{{ route('absensi.pulang', $absensiJadwalAktif->id) }}"
    class="mt-6 bg-white border border-gray-200 rounded-xl p-6"
>

                <h3 class="font-semibold text-gray-800">
                    Alasan Kepulangan
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Pilih alasan kepulangan kamu.
                </p>

                <select
                    id="alasan-pulang"
                    class="mt-3 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    required
                >
                    <option value="">-- Pilih Alasan --</option>
                    <option value="Urusan sekolah/kampus">Urusan sekolah/kampus</option>
                    <option value="Keperluan pribadi">Keperluan pribadi</option>
                    <option value="Sakit atau kondisi kesehatan">Sakit atau kondisi kesehatan</option>
                    <option value="Izin dari pembimbing">Izin dari pembimbing</option>
                    <option value="Lainnya">Lainnya</option>
                </select>

                <textarea
                    id="keterangan-pulang"
                    rows="3"
                    maxlength="1000"
                    placeholder="Jelaskan alasan kepulangan kamu..."
                    class="mt-3 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                ></textarea>

                <p class="text-xs text-gray-500 mt-1">
                    Keterangan tambahan dapat diisi untuk menjelaskan alasan lebih lanjut.
                </p>

            </div>

            {{-- KIRIM PRESENSI PULANG --}}
            <button
                type="button"
                id="kirim-presensi-pulang"
                class="mt-6 w-full px-5 py-3 bg-green-600 !text-white rounded-lg font-semibold hover:bg-green-700 disabled:opacity-50"
            >
                Kirim Presensi Pulang
            </button>

            <p
                id="pesan-kirim-pulang"
                class="mt-4 text-sm text-center"
            ></p>

        </div>

    @endif

    </div>

                </div>


            {{-- ADA JADWAL, BELUM PRESENSI --}}
@elseif ($jadwalAktif)

    {{-- CEK STATUS PENDAFTARAN WAJAH --}}
    @if (!$pendaftaranWajah || $pendaftaranWajah->status !== 'approved')

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            @if (!$pendaftaranWajah)

                <div class="bg-red-50 border border-red-200 rounded-xl p-5">

                    <h2 class="text-lg font-bold text-red-800">
                        Pendaftaran Wajah Belum Dilakukan
                    </h2>

                    <p class="text-sm text-red-700 mt-2">
                        Kamu harus mendaftarkan foto wajah terlebih dahulu
                        sebelum dapat melakukan presensi.
                    </p>

                    <a
                        href="{{ route('face-registration.index') }}"
                        class="inline-block mt-5 px-5 py-3 bg-indigo-600 !text-white rounded-lg font-semibold hover:bg-indigo-700"
                    >
                        Daftar Wajah Sekarang
                    </a>

                </div>

            @elseif ($pendaftaranWajah->status === 'pending')

                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">

                    <h2 class="text-lg font-bold text-yellow-800">
                        Pendaftaran Wajah Sedang Diperiksa
                    </h2>

                    <p class="text-sm text-yellow-700 mt-2">
                        Foto wajah kamu sudah berhasil dikirim.
                        Silakan menunggu admin menyelesaikan pemeriksaan.
                    </p>

                    <span class="inline-block mt-4 px-4 py-2 rounded-full bg-yellow-100 text-yellow-800 text-sm font-semibold">
                        Menunggu Persetujuan
                    </span>

                </div>

            @elseif ($pendaftaranWajah->status === 'rejected')

                <div class="bg-red-50 border border-red-200 rounded-xl p-5">

                    <h2 class="text-lg font-bold text-red-800">
                        Pendaftaran Wajah Ditolak
                    </h2>

                    <p class="text-sm text-red-700 mt-2">
                        Pendaftaran wajah kamu belum disetujui admin.
                        Silakan periksa catatan admin dan lakukan pendaftaran ulang.
                    </p>

                    @if ($pendaftaranWajah->catatan_admin)

                        <div class="mt-4 bg-white rounded-lg border border-red-200 p-4">

                            <p class="text-xs font-semibold text-gray-500 uppercase">
                                Catatan Admin
                            </p>

                            <p class="text-sm text-gray-800 mt-2">
                                {{ $pendaftaranWajah->catatan_admin }}
                            </p>

                        </div>

                    @endif

                    <a
                        href="{{ route('face-registration.index') }}"
                        class="inline-block mt-5 px-5 py-3 bg-red-600 !text-white rounded-lg font-semibold hover:bg-red-700"
                    >
                        Daftar Ulang Wajah
                    </a>

                </div>

            @else

                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">

                    <h2 class="text-lg font-bold text-gray-800">
                        Verifikasi Wajah Belum Tersedia
                    </h2>

                    <p class="text-sm text-gray-600 mt-2">
                        Status pendaftaran wajah belum memenuhi persyaratan presensi.
                        Silakan hubungi admin.
                    </p>

                </div>

            @endif

        </div>

    @else

        {{-- PENDAFTARAN WAJAH SUDAH DISETUJUI --}}

                    {{-- INFO SHIFT --}}
                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-5 mb-6">

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                            <div>
                                <p class="text-xs text-indigo-600">
                                    Shift Aktif
                                </p>

                                <p class="font-semibold text-indigo-900 mt-1">
                                    {{ $jadwalAktif->shift }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-indigo-600">
                                    Jam Mulai
                                </p>

                                <p class="font-semibold text-indigo-900 mt-1">
                                    {{ $jadwalAktif->jam_mulai }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-indigo-600">
                                    Jam Selesai
                                </p>

                                <p class="font-semibold text-indigo-900 mt-1">
                                    {{ $jadwalAktif->jam_selesai }}
                                </p>
                            </div>

                        </div>

                    </div>


                    {{-- FOTO --}}
                    <div>

                        <h3 class="text-lg font-semibold text-gray-800">
                            Foto Kehadiran
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Ambil foto sebagai bukti kehadiran.
                        </p>

                    </div>


                    <div class="flex justify-center mt-5">

                        <div class="w-[300px] h-[225px] rounded-xl overflow-hidden bg-gray-900">

                            <video
                                id="kamera"
                                autoplay
                                playsinline
                                class="w-full h-full object-cover"
                            ></video>

                        </div>

                    </div>


                    {{-- PREVIEW FOTO --}}
                    <div
                        id="preview-container"
                        class="hidden mt-5"
                    >

                        <p class="font-semibold text-gray-700 mb-2">
                            Preview Foto
                        </p>

                        <div class="flex justify-center">

                            <div class="w-[300px] h-[225px] rounded-xl overflow-hidden bg-gray-900">

                                <img
                                    id="preview"
                                    class="w-full h-full object-cover"
                                    alt="Preview foto presensi"
                                >

                            </div>

                        </div>

                    </div>


                    {{-- BUTTON KAMERA --}}
                    <div class="flex flex-wrap gap-3 mt-6">

                        <button
                            type="button"
                            id="mulai-kamera"
                            class="px-5 py-3 bg-blue-600 !text-white rounded-lg font-semibold hover:bg-blue-700"
                        >
                            Mulai Kamera
                        </button>


                        <button
                            type="button"
                            id="ambil-foto"
                            class="hidden px-5 py-3 bg-green-600 !text-white rounded-lg font-semibold hover:bg-green-700"
                        >
                            Ambil Foto
                        </button>


                        <button
                            type="button"
                            id="foto-ulang"
                            class="hidden px-5 py-3 bg-gray-600 !text-white rounded-lg font-semibold hover:bg-gray-700"
                        >
                            Foto Ulang
                        </button>

                    </div>


                    <p
                        id="pesan"
                        class="mt-4 text-sm text-gray-500"
                    ></p>


                    {{-- LOKASI --}}
<div class="mt-8 border-t pt-6">

    <h2 class="text-lg font-semibold text-gray-800">
        Lokasi Magang
    </h2>

    <p class="text-sm text-gray-500 mt-1">
        Lokasi digunakan untuk memastikan kamu berada di tempat magang.
    </p>

    <div class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-5">

        <div class="flex items-start gap-4">

            <div class="flex-shrink-0 w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center">
                <span class="text-xl">📍</span>
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                    Tempat Magang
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

        {{-- Data GPS tetap disimpan di elemen tersembunyi
             agar JavaScript tetap bisa menggunakannya --}}
        <span id="latitude" class="hidden">-</span>
        <span id="longitude" class="hidden">-</span>
        <span id="akurasi" class="hidden">-</span>

        <button
            type="button"
            id="ambil-lokasi"
            class="mt-5 w-full px-5 py-3 bg-indigo-600 !text-white rounded-xl font-semibold hover:bg-indigo-700 transition"
        >
            📍 Ambil Lokasi
        </button>

        <p
            id="pesan-lokasi"
            class="mt-3 text-sm text-gray-500"
        ></p>

    </div>

</div>


                    {{-- KONFIRMASI --}}
                    <div
                        id="konfirmasi"
                        class="hidden mt-8 border-t pt-8"
                    >

                        <div class="bg-gray-50 rounded-xl p-5">

                            <div class="mb-5">

                                <h2 class="text-xl font-bold text-gray-800">
                                    Konfirmasi Presensi
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    Periksa data presensi sebelum mengirim.
                                </p>

                            </div>


                            {{-- FOTO KONFIRMASI --}}
                            <div class="flex justify-center mb-6">

                                <div class="w-[300px] h-[225px] rounded-xl overflow-hidden bg-gray-900">

                                    <img
                                        id="konfirmasi-foto"
                                        class="w-full h-full object-cover"
                                        alt="Foto konfirmasi presensi"
                                    >

                                </div>

                            </div>


                            <div class="bg-white rounded-xl p-5 space-y-4">


                                {{-- DATA UTAMA --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Nama
                                        </p>

                                        <p
                                            id="konfirmasi-nama"
                                            class="font-semibold text-gray-800"
                                        >
                                            -
                                        </p>
                                    </div>


                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Tanggal
                                        </p>

                                        <p
                                            id="konfirmasi-tanggal"
                                            class="font-semibold text-gray-800"
                                        >
                                            -
                                        </p>
                                    </div>


                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Jam Masuk
                                        </p>

                                        <p
                                            id="konfirmasi-jam"
                                            class="font-semibold text-gray-800"
                                        >
                                            -
                                        </p>
                                    </div>


                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Shift
                                        </p>

                                        <p
                                            id="konfirmasi-shift"
                                            class="font-semibold text-gray-800"
                                        >
                                            -
                                        </p>
                                    </div>


                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Jam Kerja
                                        </p>

                                        <p
                                            id="konfirmasi-jadwal"
                                            class="font-semibold text-gray-800"
                                        >
                                            -
                                        </p>
                                    </div>


                                    <div>
                                        <p class="text-xs text-gray-500">
                                            Status
                                        </p>

                                        <span
                                            id="konfirmasi-status"
                                            class="inline-flex px-3 py-1 rounded-full text-xs font-semibold"
                                        >
                                            -
                                        </span>
                                    </div>

                                </div>


                                {{-- LOKASI --}}
                                <div class="border-t pt-4">

                                    <p class="text-xs text-gray-500">
                                        Lokasi
                                    </p>

                                    <p
                                        id="konfirmasi-lokasi"
                                        class="font-semibold text-gray-800 mt-1"
                                    >
                                        -
                                    </p>

                                    <p
                                        id="konfirmasi-alamat"
                                        class="text-sm text-gray-500 mt-1"
                                    >
                                        -
                                    </p>

                                </div>


                                {{-- JARAK DAN AKURASI --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t pt-4">

                                    <div>

                                        <p class="text-xs text-gray-500">
                                            Jarak dari lokasi
                                        </p>

                                        <p
                                            id="konfirmasi-jarak"
                                            class="font-semibold text-gray-800"
                                        >
                                            -
                                        </p>

                                    </div>


                                    <div>

                                        <p class="text-xs text-gray-500">
                                            Akurasi GPS
                                        </p>

                                        <p
                                            id="konfirmasi-akurasi"
                                            class="font-semibold text-gray-800"
                                        >
                                            -
                                        </p>

                                    </div>

                                </div>

                            </div>


                            {{-- BUTTON KONFIRMASI --}}
                            <div class="flex flex-col sm:flex-row gap-3 mt-5">

                                <button
                                    type="button"
                                    id="batal-konfirmasi"
                                    class="w-full sm:w-1/2 px-5 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300"
                                >
                                    Batal / Periksa Lagi
                                </button>


                                <button
                                    type="button"
                                    id="kirim-absensi"
                                    class="w-full sm:w-1/2 px-5 py-3 bg-indigo-600 !text-white rounded-lg font-semibold hover:bg-indigo-700"
                                >
                                    Kirim Presensi
                                </button>

                            </div>


                            <p
                                id="pesan-kirim"
                                class="mt-4 text-sm text-center"
                            ></p>

                        </div>

                    </div>

                </div>
    @endif

            {{-- TIDAK ADA JADWAL --}}
            @else

                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">

                    <div class="flex items-start gap-3">

                        <div class="text-yellow-600 text-2xl">
                            ⏰
                        </div>

                        <div>

                            <h2 class="font-semibold text-yellow-800 text-lg">
                                Belum Ada Jadwal Presensi
                            </h2>

                            <p class="text-sm text-yellow-700 mt-1">
                                Saat ini tidak ada jadwal presensi yang sedang aktif.
                            </p>

                            <p class="text-sm text-yellow-700 mt-2">
                                Silakan kembali pada waktu presensi yang telah ditentukan.
                            </p>

                        </div>

                    </div>

                </div>

            @endif

            </div>

        </div>
    </div>


    <script>

        // =========================================================
        // JAM REAL-TIME
        // =========================================================

        function updateWaktu() {

            const sekarang = new Date();

            const waktu = sekarang.toLocaleTimeString(
                'id-ID',
                {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                }
            );

            const tanggal = sekarang.toLocaleDateString(
                'id-ID',
                {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                }
            );

            const element =
                document.getElementById('waktu-sekarang');

            if (element) {

                element.textContent =
                    `${tanggal}, ${waktu}`;

            }

        }

        updateWaktu();

        setInterval(updateWaktu, 1000);


        // =========================================================
        // ELEMENT
        // =========================================================

        const video =
            document.getElementById('kamera');

        const mulaiKamera =
            document.getElementById('mulai-kamera');

        const ambilFoto =
            document.getElementById('ambil-foto');

        const fotoUlang =
            document.getElementById('foto-ulang');

        const previewContainer =
            document.getElementById('preview-container');

        const preview =
            document.getElementById('preview');

        const pesan =
            document.getElementById('pesan');

        const ambilLokasi =
            document.getElementById('ambil-lokasi');

        const latitudeText =
            document.getElementById('latitude');

        const longitudeText =
            document.getElementById('longitude');

        const akurasiText =
            document.getElementById('akurasi');

        const pesanLokasi =
            document.getElementById('pesan-lokasi');

        const konfirmasi =
            document.getElementById('konfirmasi');

        const batalKonfirmasi =
            document.getElementById('batal-konfirmasi');

        const kirimAbsensi =
            document.getElementById('kirim-absensi');

        const pesanKirim =
            document.getElementById('pesan-kirim');


        let stream = null;

        let fotoBase64 = null;

        let lokasiData = null;


        // =========================================================
        // KAMERA
        // =========================================================

        if (
            video &&
            mulaiKamera &&
            ambilFoto &&
            fotoUlang
        ) {

            mulaiKamera.addEventListener(
                'click',
                async () => {

                    try {

                        stream =
                            await navigator.mediaDevices.getUserMedia({
                                video: {
                                    facingMode: 'user'
                                },
                                audio: false
                            });


                        video.srcObject =
                            stream;


                        mulaiKamera.classList.add(
                            'hidden'
                        );


                        ambilFoto.classList.remove(
                            'hidden'
                        );


                        pesan.textContent =
                            'Kamera aktif. Silakan ambil foto.';


                    } catch (error) {

                        console.error(error);

                        pesan.textContent =
                            'Kamera tidak dapat digunakan. Pastikan izin kamera diberikan pada browser.';

                    }

                }
            );


            // =====================================================
            // AMBIL FOTO
            // =====================================================

            ambilFoto.addEventListener(
                'click',
                () => {

                    if (
                        !video.videoWidth ||
                        !video.videoHeight
                    ) {

                        pesan.textContent =
                            'Kamera belum siap. Silakan tunggu sebentar.';

                        return;

                    }


                    const canvas =
                        document.createElement(
                            'canvas'
                        );


                    canvas.width =
                        video.videoWidth;

                    canvas.height =
                        video.videoHeight;


                    const context =
                        canvas.getContext('2d');


                    context.drawImage(
                        video,
                        0,
                        0,
                        canvas.width,
                        canvas.height
                    );


                    fotoBase64 =
                        canvas.toDataURL(
                            'image/jpeg',
                            0.9
                        );


                    preview.src =
                        fotoBase64;


                    previewContainer.classList.remove(
                        'hidden'
                    );


                    ambilFoto.classList.add(
                        'hidden'
                    );


                    fotoUlang.classList.remove(
                        'hidden'
                    );


                    pesan.textContent =
                        'Foto berhasil diambil. Silakan ambil lokasi.';

                }
            );


            // =====================================================
            // FOTO ULANG
            // =====================================================

            fotoUlang.addEventListener(
                'click',
                () => {

                    fotoBase64 = null;

                    preview.src = '';

                    previewContainer.classList.add(
                        'hidden'
                    );

                    fotoUlang.classList.add(
                        'hidden'
                    );

                    ambilFoto.classList.remove(
                        'hidden'
                    );

                    pesan.textContent =
                        'Silakan ambil foto kembali.';

                }
            );

        }


        // =========================================================
        // AMBIL LOKASI
        // =========================================================

        if (ambilLokasi) {

            ambilLokasi.addEventListener(
                'click',
                () => {

                    if (!fotoBase64) {

                        pesanLokasi.textContent =
                            '❌ Silakan ambil foto terlebih dahulu.';

                        return;

                    }


                    if (!navigator.geolocation) {

                        pesanLokasi.textContent =
                            '❌ Browser kamu tidak mendukung fitur lokasi.';

                        return;

                    }


                    pesanLokasi.textContent =
                        'Sedang mengambil lokasi...';


                    ambilLokasi.disabled =
                        true;


                    navigator.geolocation.getCurrentPosition(

                        async (position) => {

                            const latitude =
                                position.coords.latitude;

                            const longitude =
                                position.coords.longitude;

                            const akurasi =
                                position.coords.accuracy;


                            latitudeText.textContent =
                                latitude.toFixed(7);


                            longitudeText.textContent =
                                longitude.toFixed(7);


                            akurasiText.textContent =
                                `${akurasi.toFixed(2)} meter`;


                            pesanLokasi.textContent =
                                'Memeriksa lokasi...';


                            try {

                                const response =
                                    await fetch(
                                        "{{ route('absensi.preview') }}",
                                        {
                                            method: 'POST',

                                            headers: {
                                                'Content-Type':
                                                    'application/json',

                                                'Accept':
                                                    'application/json',

                                                'X-CSRF-TOKEN':
                                                    document
                                                        .querySelector(
                                                            'meta[name="csrf-token"]'
                                                        )
                                                        .getAttribute(
                                                            'content'
                                                        )
                                            },

                                            body:
                                                JSON.stringify({
                                                    latitude:
                                                        latitude,

                                                    longitude:
                                                        longitude,

                                                    akurasi:
                                                        akurasi
                                                })
                                        }
                                    );


                                const data =
                                    await response.json();


                                if (!response.ok) {

    if (response.status === 403 && data.redirect) {
        window.location.href = data.redirect;
        return;
    }

    throw new Error(
        data.message ||
        'Lokasi tidak valid.'
    );

}


                                lokasiData =
                                    data.data;


                                // =================================================
                                // ISI DATA KONFIRMASI
                                // =================================================

                                document.getElementById(
                                    'konfirmasi-foto'
                                ).src =
                                    fotoBase64;


                                document.getElementById(
                                    'konfirmasi-nama'
                                ).textContent =
                                    lokasiData.nama;


                                document.getElementById(
                                    'konfirmasi-tanggal'
                                ).textContent =
                                    lokasiData.tanggal_formatted;


                                document.getElementById(
                                    'konfirmasi-jam'
                                ).textContent =
                                    lokasiData.jam;


                                document.getElementById(
                                    'konfirmasi-shift'
                                ).textContent =
                                    lokasiData.shift;


                                document.getElementById(
                                    'konfirmasi-jadwal'
                                ).textContent =
                                    `${lokasiData.jam_mulai} - ${lokasiData.jam_selesai}`;


                                document.getElementById(
                                    'konfirmasi-lokasi'
                                ).textContent =
                                    lokasiData.lokasi;


                                document.getElementById(
                                    'konfirmasi-alamat'
                                ).textContent =
                                    lokasiData.alamat;


                                document.getElementById(
                                    'konfirmasi-jarak'
                                ).textContent =
                                    `${lokasiData.jarak} meter`;


                                document.getElementById(
                                    'konfirmasi-akurasi'
                                ).textContent =
                                    `${Number(lokasiData.akurasi).toFixed(2)} meter`;


                                // =================================================
                                // STATUS
                                // =================================================

                                const statusElement =
                                    document.getElementById(
                                        'konfirmasi-status'
                                    );


                                if (
                                    lokasiData.status ===
                                    'hadir'
                                ) {

                                    statusElement.textContent =
                                        'Hadir';

                                    statusElement.className =
                                        'inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700';

                                } else {

                                    statusElement.textContent =
                                        'Terlambat';

                                    statusElement.className =
                                        'inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700';

                                }


                                // =================================================
                                // TAMPILKAN KONFIRMASI
                                // =================================================

                                konfirmasi.classList.remove(
                                    'hidden'
                                );


                                pesanLokasi.textContent =
                                    '✅ Lokasi berhasil diperiksa. Silakan periksa data sebelum mengirim.';


                                konfirmasi.scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'start'
                                });


                            } catch (error) {

                                console.error(error);


                                pesanLokasi.textContent =
                                    error.message ||
                                    'Gagal memeriksa lokasi.';

                            } finally {

                                ambilLokasi.disabled =
                                    false;

                            }

                        },


                        (error) => {

                            console.error(error);


                            pesanLokasi.textContent =
                                '❌ Lokasi tidak dapat diambil. Pastikan izin lokasi diberikan pada browser.';


                            ambilLokasi.disabled =
                                false;

                        },


                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }

                    );

                }
            );

        }


        // =========================================================
        // BATAL KONFIRMASI
        // =========================================================

        if (batalKonfirmasi) {

            batalKonfirmasi.addEventListener(
                'click',
                () => {

                    konfirmasi.classList.add(
                        'hidden'
                    );


                    lokasiData = null;


                    pesanKirim.textContent =
                        '';


                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });

                }
            );

        }


        // =========================================================
        // KIRIM PRESENSI
        // =========================================================

        if (kirimAbsensi) {

            kirimAbsensi.addEventListener(
                'click',
                async () => {

                    if (
                        !fotoBase64 ||
                        !lokasiData
                    ) {

                        pesanKirim.textContent =
                            '❌ Data presensi belum lengkap.';

                        return;

                    }


                    kirimAbsensi.disabled =
                        true;


                    kirimAbsensi.textContent =
                        'Mengirim...';


                    pesanKirim.className =
                        'mt-4 text-sm text-center text-gray-500';


                    pesanKirim.textContent =
                        'Sedang menyimpan presensi...';


                    try {

                        const response =
                            await fetch(
                                "{{ route('absensi.store') }}",
                                {
                                    method: 'POST',

                                    headers: {
                                        'Content-Type':
                                            'application/json',

                                        'Accept':
                                            'application/json',

                                        'X-CSRF-TOKEN':
                                            document
                                                .querySelector(
                                                    'meta[name="csrf-token"]'
                                                )
                                                .getAttribute(
                                                    'content'
                                                )
                                    },

                                    body:
                                        JSON.stringify({

                                            foto:
                                                fotoBase64,

                                            latitude:
                                                lokasiData.latitude,

                                            longitude:
                                                lokasiData.longitude,

                                            akurasi:
                                                lokasiData.akurasi

                                        })
                                }
                            );


                        const data =
                            await response.json();


                        if (!response.ok) {

    if (response.status === 403 && data.redirect) {
        window.location.href = data.redirect;
        return;
    }

    throw new Error(
        data.message ||
        'Gagal menyimpan presensi.'
    );

}


                        pesanKirim.className =
                            'mt-4 text-sm text-center text-green-600 font-semibold';


                        pesanKirim.textContent =
                            '✅ Presensi berhasil dikirim.';


                        // Matikan kamera

                        if (stream) {

                            stream
                                .getTracks()
                                .forEach(
                                    track =>
                                        track.stop()
                                );

                        }


                        // Pindah ke bukti presensi

                        setTimeout(
                            () => {

                                window.location.href =
                                    `/absensi/${data.data.id}`;

                            },
                            500
                        );


                    } catch (error) {

                        console.error(error);


                        pesanKirim.className =
                            'mt-4 text-sm text-center text-red-600 font-semibold';


                        pesanKirim.textContent =
                            error.message ||
                            'Gagal menyimpan presensi.';


                        kirimAbsensi.disabled =
                            false;


                        kirimAbsensi.textContent =
                            'Kirim Presensi';

                    }

                }
            );

        }


// =========================================================
// PRESENSI PULANG
// =========================================================

(() => {

    const panel = document.getElementById('panel-presensi-pulang');

    // Tidak menjalankan script jika peserta belum presensi datang
    if (!panel) return;

    const video = document.getElementById('kamera-pulang');
    const mulaiKamera = document.getElementById('mulai-kamera-pulang');
    const ambilFoto = document.getElementById('ambil-foto-pulang');
    const fotoUlang = document.getElementById('foto-ulang-pulang');

    const preview = document.getElementById('preview-pulang');
    const previewContainer = document.getElementById('preview-pulang-container');

    const pesanKamera = document.getElementById('pesan-kamera-pulang');
    const ambilLokasi = document.getElementById('ambil-lokasi-pulang');
    const pesanLokasi = document.getElementById('pesan-lokasi-pulang');

    const alasan = document.getElementById('alasan-pulang');
    const keterangan = document.getElementById('keterangan-pulang');

    const tombolKirim = document.getElementById('kirim-presensi-pulang');
    const pesanKirim = document.getElementById('pesan-kirim-pulang');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')
        .getAttribute('content');

    let streamPulang = null;
    let fotoPulang = null;
    let lokasiPulang = null;

    // Mulai kamera
    mulaiKamera.addEventListener('click', async () => {

        try {

            streamPulang = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user'
                },
                audio: false
            });

            video.srcObject = streamPulang;

            mulaiKamera.classList.add('hidden');
            ambilFoto.classList.remove('hidden');

            pesanKamera.textContent = 'Kamera pulang berhasil diaktifkan.';

        } catch (error) {

            console.error(error);

            pesanKamera.textContent =
                'Kamera tidak dapat digunakan. Periksa izin kamera browser.';

        }

    });

    // Ambil foto
    ambilFoto.addEventListener('click', () => {

        if (!video.videoWidth || !video.videoHeight) {
            pesanKamera.textContent = 'Kamera belum siap.';
            return;
        }

        const canvas = document.createElement('canvas');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const context = canvas.getContext('2d');

        context.drawImage(
            video,
            0,
            0,
            canvas.width,
            canvas.height
        );

        fotoPulang = canvas.toDataURL('image/jpeg', 0.9);

        preview.src = fotoPulang;

        previewContainer.classList.remove('hidden');

        ambilFoto.classList.add('hidden');
        fotoUlang.classList.remove('hidden');

        pesanKamera.textContent = 'Foto pulang berhasil diambil.';

    });

    // Foto ulang
    fotoUlang.addEventListener('click', () => {

        fotoPulang = null;
        lokasiPulang = null;

        preview.src = '';

        previewContainer.classList.add('hidden');
        fotoUlang.classList.add('hidden');
        ambilFoto.classList.remove('hidden');

        pesanLokasi.textContent = '';
        pesanKamera.textContent = 'Silakan ambil foto kembali.';

    });

    // Ambil GPS pulang
    ambilLokasi.addEventListener('click', () => {

        if (!fotoPulang) {
            pesanLokasi.textContent =
                'Silakan ambil foto pulang terlebih dahulu.';
            return;
        }

        if (!navigator.geolocation) {
            pesanLokasi.textContent =
                'Browser tidak mendukung GPS.';
            return;
        }

        ambilLokasi.disabled = true;

        pesanLokasi.textContent = 'Sedang mengambil lokasi...';

        navigator.geolocation.getCurrentPosition(

            (position) => {

                lokasiPulang = {
                    latitude_pulang: position.coords.latitude,
                    longitude_pulang: position.coords.longitude,
                    akurasi_pulang: position.coords.accuracy
                };

                pesanLokasi.textContent =
                    'Lokasi berhasil diambil. Akurasi GPS: ' +
                    position.coords.accuracy.toFixed(2) + ' meter.';

                ambilLokasi.disabled = false;

            },

            (error) => {

                console.error(error);

                lokasiPulang = null;

                pesanLokasi.textContent =
                    'Lokasi gagal diambil. Periksa izin GPS browser.';

                ambilLokasi.disabled = false;

            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }

        );

    });

    // Kirim presensi pulang
    tombolKirim.addEventListener('click', async () => {

        if (!fotoPulang) {
            pesanKirim.textContent = 'Silakan ambil foto pulang.';
            return;
        }

        if (!lokasiPulang) {
            pesanKirim.textContent = 'Silakan ambil lokasi pulang.';
            return;
        }

        if (!alasan.value) {
            pesanKirim.textContent = 'Silakan pilih alasan kepulangan.';
            return;
        }

        if (
            alasan.value === 'Lainnya' &&
            !keterangan.value.trim()
        ) {
            pesanKirim.textContent =
                'Silakan jelaskan alasan kepulangan kamu.';
            return;
        }

        tombolKirim.disabled = true;
        tombolKirim.textContent = 'Mengirim...';

        pesanKirim.className =
            'mt-4 text-sm text-center text-gray-500';

        pesanKirim.textContent =
            'Sedang menyimpan presensi pulang...';

        try {

            const response = await fetch(panel.dataset.url, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                    body: JSON.stringify({

                        foto_pulang: fotoPulang,

                        latitude_pulang:
                            lokasiPulang.latitude_pulang,

                        longitude_pulang:
                            lokasiPulang.longitude_pulang,

                        akurasi_pulang:
                            lokasiPulang.akurasi_pulang,

                        alasan_pulang: alasan.value,

                        keterangan_pulang: keterangan.value

                    })

            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Presensi pulang gagal.'
                );
            }

            pesanKirim.className =
                'mt-4 text-sm text-center text-green-600 font-semibold';

            pesanKirim.textContent =
                'Presensi pulang berhasil dicatat.';

            if (streamPulang) {
                streamPulang.getTracks().forEach(track => track.stop());
            }

            setTimeout(() => {
                window.location.reload();
            }, 1000);

        } catch (error) {

            console.error(error);

            pesanKirim.className =
                'mt-4 text-sm text-center text-red-600 font-semibold';

            pesanKirim.textContent = error.message;

            tombolKirim.disabled = false;
            tombolKirim.textContent = 'Kirim Presensi Pulang';

        }

    });

})();

    </script>

</x-app-layout>