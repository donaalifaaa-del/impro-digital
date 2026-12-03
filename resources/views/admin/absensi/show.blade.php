<x-app-layout>

    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-gray-900">
                    Detail Presensi
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi kehadiran peserta magang
                </p>
            </div>

            <a href="{{ route('admin.absensi.index') }}"
                class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- IDENTITAS DAN RINGKASAN --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                    <div class="flex items-center gap-4 min-w-0">

                        @if ($absensi->user?->foto)
                            <img
                                src="{{ asset('storage/' . $absensi->user->foto) }}"
                                alt="Foto peserta"
                                class="w-14 h-14 rounded-xl object-cover border border-gray-200"
                            >
                        @else
                            <div class="w-14 h-14 rounded-xl bg-slate-800 text-white flex items-center justify-center text-xl font-bold">
                                {{ strtoupper(substr($absensi->user?->name ?? 'I', 0, 1)) }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <h3 class="font-bold text-gray-900 text-lg">
                                {{ $absensi->user?->name ?? '-' }}
                            </h3>
                            <p class="text-sm text-gray-500 truncate">
                                {{ $absensi->user?->email ?? '-' }}
                            </p>
                        </div>

                    </div>

                    <div>
                        @if ($absensi->status === 'hadir')
                            <span class="inline-flex px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                Hadir
                            </span>
                        @elseif ($absensi->status === 'terlambat')
                            <span class="inline-flex px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                Terlambat
                            </span>
                        @elseif ($absensi->status === 'izin')
                            <span class="inline-flex px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                Izin
                            </span>
                        @else
                            <span class="inline-flex px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">
                                Tidak Hadir
                            </span>
                        @endif
                    </div>

                </div>

                <div class="border-t border-gray-100 mt-5 pt-5">

                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-gray-900 text-sm">
                            Ringkasan Presensi
                        </h4>
                        <span class="text-xs text-gray-400">
                            {{ $absensi->tanggal?->translatedFormat('d F Y') ?? '-' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">

                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-gray-500">Hari</p>
                            <p class="mt-1 font-semibold text-gray-900 text-sm">
                                {{ $absensi->jadwal?->hari ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-gray-500">Shift</p>
                            <p class="mt-1 font-semibold text-gray-900 text-sm">
                                {{ $absensi->jadwal?->shift ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-gray-500">Jam Masuk</p>
                            <p class="mt-1 font-semibold text-gray-900 text-sm">
                                {{ $absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') : '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-gray-500">Jam Pulang</p>
                            <p class="mt-1 font-semibold text-gray-900 text-sm">
                                {{ $absensi->jam_pulang ? \Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i') : 'Belum pulang' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-gray-500">Keterlambatan</p>
                            <p class="mt-1 font-semibold text-sm {{ $absensi->menit_terlambat > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                                {{ $absensi->menit_terlambat > 0 ? $absensi->menit_terlambat . ' menit' : 'Tepat waktu' }}
                            </p>
                        </div>

                    </div>

                    @if ($absensi->jadwal)
                        <p class="text-xs text-gray-400 mt-3">
                            Jam shift:
                            {{ \Carbon\Carbon::parse($absensi->jadwal->jam_mulai)->format('H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($absensi->jadwal->jam_selesai)->format('H:i') }}
                        </p>
                    @endif

                </div>

            </div>


            {{-- FOTO BUKTI --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">

                <div class="mb-4">
                    <h3 class="font-bold text-gray-900">
                        Bukti Foto Presensi
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Dokumentasi saat peserta masuk dan pulang.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- FOTO MASUK --}}
                    <div class="rounded-xl border border-gray-200 p-3">

                        <div class="flex justify-between items-center mb-3">
                            <p class="text-sm font-semibold text-gray-800">
                                Foto Masuk
                            </p>
                            <span class="text-xs text-gray-400">
                                {{ $absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') : '-' }}
                            </span>
                        </div>

                        @if ($absensi->foto)
                            <a href="{{ asset('storage/' . $absensi->foto) }}"
                                target="_blank"
                                rel="noopener noreferrer">
                                <img
                                    src="{{ asset('storage/' . $absensi->foto) }}"
                                    alt="Foto presensi masuk"
                                    class="w-full h-52 object-contain rounded-lg bg-slate-50"
                                >
                            </a>
                        @else
                            <div class="h-52 flex items-center justify-center bg-slate-50 rounded-lg">
                                <p class="text-sm text-gray-400">
                                    Foto masuk tidak tersedia.
                                </p>
                            </div>
                        @endif

                    </div>

                    {{-- FOTO PULANG --}}
                    <div class="rounded-xl border border-gray-200 p-3">

                        <div class="flex justify-between items-center mb-3">
                            <p class="text-sm font-semibold text-gray-800">
                                Foto Pulang
                            </p>
                            <span class="text-xs text-gray-400">
                                {{ $absensi->jam_pulang ? \Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i') : '-' }}
                            </span>
                        </div>

                        @if ($absensi->foto_pulang)
                            <a href="{{ asset('storage/' . $absensi->foto_pulang) }}"
                                target="_blank"
                                rel="noopener noreferrer">
                                <img
                                    src="{{ asset('storage/' . $absensi->foto_pulang) }}"
                                    alt="Foto presensi pulang"
                                    class="w-full h-52 object-contain rounded-lg bg-slate-50"
                                >
                            </a>
                        @else
                            <div class="h-52 flex items-center justify-center bg-slate-50 rounded-lg">
                                <p class="text-sm text-gray-400">
                                    Foto pulang belum tersedia.
                                </p>
                            </div>
                        @endif

                    </div>

                </div>

            </div>


            {{-- INFORMASI DAN VERIFIKASI PULANG --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">

                    <div>
                        <h3 class="font-bold text-gray-900">
                            Informasi Kepulangan
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Alasan dan hasil pemeriksaan kepulangan peserta.
                        </p>
                    </div>

                    @if ($absensi->status_verifikasi_pulang === 'menunggu')
                        <span class="inline-flex w-fit px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                            Menunggu
                        </span>
                    @elseif ($absensi->status_verifikasi_pulang === 'disetujui')
                        <span class="inline-flex w-fit px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                            Disetujui
                        </span>
                    @elseif ($absensi->status_verifikasi_pulang === 'ditolak')
                        <span class="inline-flex w-fit px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                            Ditolak
                        </span>
                    @else
                        <span class="inline-flex w-fit px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">
                            Belum / Tidak Perlu Verifikasi
                        </span>
                    @endif

                </div>

                @if ($absensi->jam_pulang)

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-gray-500">Status Kepulangan</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ ucfirst(str_replace('_', ' ', $absensi->status_pulang ?? '-')) }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-gray-500">Alasan Kepulangan</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $absensi->alasan_pulang ?? '-' }}
                            </p>
                        </div>

                    </div>

                    @if ($absensi->keterangan_pulang)
                        <div class="mt-3 rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-gray-500">
                                Keterangan Tambahan
                            </p>
                            <p class="mt-1 text-sm text-gray-800 whitespace-pre-line">
                                {{ $absensi->keterangan_pulang }}
                            </p>
                        </div>
                    @endif

                    <div class="border-t border-gray-100 mt-5 pt-5">

                        @if ($absensi->status_verifikasi_pulang === 'menunggu')

                            <div class="mb-4 rounded-xl bg-amber-50 border border-amber-100 p-3">
                                <p class="text-sm text-amber-800">
                                    Permohonan kepulangan ini menunggu pemeriksaan admin.
                                </p>
                            </div>

                            @if ($errors->any())
                                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4">
                                    <ul class="list-disc pl-5 text-sm text-red-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form
                                action="{{ route('admin.absensi.verifikasi-pulang', $absensi) }}"
                                method="POST"
                                class="space-y-3"
                                onsubmit="return confirm('Apakah kamu yakin ingin menyimpan hasil verifikasi ini?')"
                            >
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-2">
                                        Keputusan Admin
                                    </label>

                                    <select
                                        name="status_verifikasi_pulang"
                                        id="status-verifikasi-pulang"
                                        required
                                        class="w-full sm:max-w-md rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500"
                                    >
                                        <option value="">Pilih keputusan</option>
                                        <option value="disetujui">Setujui Kepulangan</option>
                                        <option value="ditolak">Tolak Kepulangan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-2">
                                        Catatan Admin
                                    </label>

                                    <textarea
                                        name="catatan_verifikasi_pulang"
                                        id="catatan-verifikasi-pulang"
                                        rows="2"
                                        maxlength="1000"
                                        class="w-full rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500"
                                        placeholder="Isi alasan jika permohonan ditolak..."
                                    >{{ old('catatan_verifikasi_pulang') }}</textarea>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Wajib diisi jika kepulangan ditolak.
                                    </p>
                                </div>

                                <button
                                    type="submit"
                                    class="inline-flex items-center px-5 py-2.5 bg-slate-800 text-white text-sm font-semibold rounded-xl hover:bg-slate-700 transition"
                                >
                                    Simpan Verifikasi
                                </button>

                            </form>

                        @elseif ($absensi->status_verifikasi_pulang === 'disetujui')

                            <p class="text-sm text-emerald-700">
                                Alasan kepulangan telah disetujui admin.
                            </p>

                        @elseif ($absensi->status_verifikasi_pulang === 'ditolak')

                            <p class="text-sm text-red-700">
                                Alasan kepulangan tidak disetujui admin.
                            </p>

                        @else

                            <p class="text-sm text-gray-500">
                                Kepulangan ini tidak memerlukan persetujuan khusus.
                            </p>

                        @endif

                    </div>

                    {{-- RIWAYAT VERIFIKASI --}}
                    @if ($absensi->diverifikasi_pulang_pada)

                        <div class="mt-4 rounded-xl bg-slate-50 p-4">

                            <p class="text-xs font-semibold text-gray-500 mb-2">
                                RIWAYAT VERIFIKASI
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                                <div>
                                    <p class="text-xs text-gray-500">
                                        Diverifikasi oleh
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900 mt-1">
                                        {{ $absensi->verifikatorPulang?->name ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">
                                        Waktu verifikasi
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900 mt-1">
                                        {{ $absensi->diverifikasi_pulang_pada->format('d-m-Y H:i') }}
                                    </p>
                                </div>

                            </div>

                            <div class="mt-3">
                                <p class="text-xs text-gray-500">
                                    Catatan admin
                                </p>
                                <p class="text-sm text-gray-800 mt-1 whitespace-pre-line">
                                    {{ $absensi->catatan_verifikasi_pulang ?: 'Tidak ada catatan.' }}
                                </p>
                            </div>

                        </div>

                    @endif

                @else

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-sm text-gray-500">
                            Peserta belum melakukan presensi pulang.
                        </p>
                    </div>

                @endif

            </div>


            {{-- LOKASI PRESENSI --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">

                <h3 class="font-bold text-gray-900">
                    Lokasi Presensi
                </h3>

                <p class="text-xs text-gray-500 mt-1 mb-4">
                    Informasi lokasi GPS saat peserta melakukan presensi.
                </p>

                <div class="rounded-xl bg-slate-50 p-3 mb-4">
                    <p class="text-xs text-gray-500">Tempat Magang</p>
                    <p class="text-sm font-semibold text-gray-900 mt-1">
                        IMPro Digital
                    </p>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                        Taman Bandara Regency Blok F4, Upek-Upek, Asrikaton,
                        Kec. Pakis, Kabupaten Malang, Jawa Timur 65154
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    {{-- GPS MASUK --}}
                    <div class="border border-gray-200 rounded-xl p-4">

                        <p class="text-sm font-semibold text-gray-800 mb-3">
                            Lokasi Masuk
                        </p>

                        <div class="space-y-1 text-xs text-gray-500">
                            <p>
                                Latitude: {{ $absensi->latitude ?? '-' }}
                            </p>
                            <p>
                                Longitude: {{ $absensi->longitude ?? '-' }}
                            </p>
                            <p>
                                Akurasi: {{ $absensi->akurasi ?? '-' }} meter
                            </p>
                        </div>

                        @if ($absensi->latitude && $absensi->longitude)
                            <a
                                href="https://www.google.com/maps?q={{ $absensi->latitude }},{{ $absensi->longitude }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-3 inline-flex text-xs font-semibold text-indigo-600 hover:text-indigo-800"
                            >
                                Lihat di Google Maps ↗
                            </a>
                        @else
                            <p class="mt-3 text-xs text-gray-400">
                                Data lokasi tidak tersedia.
                            </p>
                        @endif

                    </div>

                    {{-- GPS PULANG --}}
                    <div class="border border-gray-200 rounded-xl p-4">

                        <p class="text-sm font-semibold text-gray-800 mb-3">
                            Lokasi Pulang
                        </p>

                        <div class="space-y-1 text-xs text-gray-500">
                            <p>
                                Latitude: {{ $absensi->latitude_pulang ?? '-' }}
                            </p>
                            <p>
                                Longitude: {{ $absensi->longitude_pulang ?? '-' }}
                            </p>
                            <p>
                                Akurasi: {{ $absensi->akurasi_pulang ?? '-' }} meter
                            </p>
                        </div>

                        @if ($absensi->latitude_pulang && $absensi->longitude_pulang)
                            <a
                                href="https://www.google.com/maps?q={{ $absensi->latitude_pulang }},{{ $absensi->longitude_pulang }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-3 inline-flex text-xs font-semibold text-indigo-600 hover:text-indigo-800"
                            >
                                Lihat di Google Maps ↗
                            </a>
                        @else
                            <p class="mt-3 text-xs text-gray-400">
                                Data lokasi tidak tersedia.
                            </p>
                        @endif

                    </div>

                </div>

            </div>


            {{-- UBAH STATUS --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <h3 class="font-bold text-gray-900">
                            Ubah Status Presensi
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Perbarui status kehadiran jika diperlukan.
                        </p>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('admin.absensi.update-status', $absensi) }}"
                        class="flex flex-col sm:flex-row gap-2"
                        onsubmit="return confirm('Simpan perubahan status presensi?')"
                    >
                        @csrf
                        @method('PUT')

                        <select
                            name="status"
                            class="rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500"
                        >
                            <option value="hadir" @selected($absensi->status === 'hadir')>
                                Hadir
                            </option>
                            <option value="terlambat" @selected($absensi->status === 'terlambat')>
                                Terlambat
                            </option>
                            <option value="izin" @selected($absensi->status === 'izin')>
                                Izin
                            </option>
                            <option value="tidak_hadir" @selected($absensi->status === 'tidak_hadir')>
                                Tidak Hadir
                            </option>
                        </select>

                        <button
                            type="submit"
                            class="px-5 py-2.5 bg-slate-800 text-white text-sm font-semibold rounded-xl hover:bg-slate-700 transition"
                        >
                            Simpan Status
                        </button>

                    </form>

                </div>

            </div>


            {{-- KEMBALI --}}
            <div class="flex justify-end pb-4">

                <a
                    href="{{ route('admin.absensi.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition"
                >
                    ← Kembali ke Riwayat Presensi
                </a>

            </div>

        </div>
    </div>

</x-app-layout>
