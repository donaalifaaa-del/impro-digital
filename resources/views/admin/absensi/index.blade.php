<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="font-semibold mb-2">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            
{{-- FILTER PRESENSI --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">

    {{-- HEADER FILTER --}}
    <div class="flex items-center gap-3 mb-6">

        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-5 h-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3 4h18M6 9h12m-9 5h6m-4 5h2"/>
            </svg>
        </div>

        <div>
            <h3 class="font-bold text-gray-900">
                Filter Presensi
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Temukan data berdasarkan tanggal, peserta, dan status.
            </p>
        </div>

    </div>

    <form method="GET"
        action="{{ route('admin.absensi.index') }}"
        class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">


{{-- FILTER BULAN --}}
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        Bulan
    </label>

    <select name="bulan"
        class="w-full rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500">

        @foreach ([
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ] as $angka => $namaBulan)

            <option value="{{ $angka }}"
                @selected($bulan == $angka)>
                {{ $namaBulan }}
            </option>

        @endforeach
    </select>
</div>

{{-- FILTER TAHUN --}}
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        Tahun
    </label>

    <select name="tahun"
        class="w-full rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500">

        @foreach ($tahunTersedia as $opsiTahun)
            <option value="{{ $opsiTahun }}"
                @selected($tahun == $opsiTahun)>
                {{ $opsiTahun }}
            </option>
        @endforeach

    </select>
</div>


        {{-- TANGGAL --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Tanggal Presensi
            </label>

            <input type="date"
                name="tanggal"
                value="{{ request('tanggal') }}"
                class="w-full rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500">
        </div>

        {{-- PESERTA --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Peserta Intern
            </label>

            <select name="user_id"
                class="w-full rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500">

                <option value="">Semua Peserta</option>

                @foreach ($intern as $user)
                    <option value="{{ $user->id }}"
                        @selected(request('user_id') == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- STATUS KEHADIRAN --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Status Kehadiran
            </label>

            <select name="status"
                class="w-full rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500">

                <option value="">Semua Status</option>

                <option value="hadir" @selected(request('status') === 'hadir')>
                    Hadir
                </option>

                <option value="terlambat" @selected(request('status') === 'terlambat')>
                    Terlambat
                </option>

                <option value="izin" @selected(request('status') === 'izin')>
                    Izin
                </option>

                <option value="tidak_hadir" @selected(request('status') === 'tidak_hadir')>
                    Tidak Hadir
                </option>

            </select>
        </div>

        {{-- VERIFIKASI PULANG --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Verifikasi Pulang
            </label>

            <select name="verifikasi_pulang"
                class="w-full rounded-xl border-gray-300 text-sm focus:border-slate-500 focus:ring-slate-500">

                <option value="">Semua Verifikasi</option>

                <option value="menunggu" @selected(request('verifikasi_pulang') === 'menunggu')>
                    Menunggu
                </option>

                <option value="disetujui" @selected(request('verifikasi_pulang') === 'disetujui')>
                    Disetujui
                </option>

                <option value="ditolak" @selected(request('verifikasi_pulang') === 'ditolak')>
                    Ditolak
                </option>

                <option value="tidak_perlu" @selected(request('verifikasi_pulang') === 'tidak_perlu')>
                    Tidak Perlu
                </option>

            </select>
        </div>

        {{-- TOMBOL --}}
        <div class="md:col-span-2 xl:col-span-4 flex flex-col sm:flex-row justify-end gap-3 pt-3 border-t border-gray-100">

            <a href="{{ route('admin.absensi.index') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 border border-gray-300 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                Reset Filter
            </a>

            <button type="submit"
                class="inline-flex items-center justify-center px-6 py-2.5 bg-slate-800 text-white rounded-xl text-sm font-semibold hover:bg-slate-700 transition">
                Terapkan Filter
            </button>

        </div>

    </form>

</div>


            
{{-- RIWAYAT PRESENSI --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

    {{-- HEADER RIWAYAT --}}
    <div class="px-6 py-5 border-b border-gray-100">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>
                <h3 class="text-lg font-bold text-gray-900">
                    Riwayat Presensi
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $absensi->total() }} catatan presensi ditemukan
                </p>
            </div>

            <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 bg-slate-100 px-3 py-2 rounded-lg">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Data Kehadiran
            </span>

        </div>

    </div>

    {{-- TABEL --}}
    <div class="overflow-x-auto">

        <table class="min-w-[950px] w-full text-sm">

            <thead class="bg-slate-50 text-gray-500">

                <tr>
                    <th class="px-6 py-4 text-left font-semibold">
                        Peserta
                    </th>

                    <th class="px-5 py-4 text-left font-semibold">
                        Tanggal / Shift
                    </th>

                    <th class="px-5 py-4 text-left font-semibold">
                        Waktu Presensi
                    </th>

                    <th class="px-5 py-4 text-left font-semibold">
                        Kehadiran
                    </th>

                    <th class="px-5 py-4 text-left font-semibold">
                        Verifikasi
                    </th>

                    <th class="px-5 py-4 text-center font-semibold">
                        Aksi
                    </th>
                </tr>

            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($absensi as $item)

                    <tr class="hover:bg-slate-50 transition">

                        {{-- PESERTA --}}
                        <td class="px-6 py-4">

                            <div class="flex items-center gap-3">

                                @if ($item->user?->foto)

                                    <img
                                        src="{{ asset('storage/' . $item->user->foto) }}"
                                        class="w-10 h-10 rounded-xl object-cover border border-gray-200"
                                        alt="{{ $item->user->name }}">

                                @else

                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($item->user?->name ?? '?', 0, 1)) }}
                                    </div>

                                @endif

                                <div>
                                    <p class="font-semibold text-gray-900">
                                        {{ $item->user?->name ?? '-' }}
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        Peserta Magang
                                    </p>
                                </div>

                            </div>

                        </td>

                        {{-- TANGGAL DAN SHIFT --}}
<td class="px-5 py-4">

    <p class="font-semibold text-gray-800">
        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
    </p>

    <p class="text-xs text-gray-500 mt-2">
        Penugasan:
        <span class="font-semibold text-gray-800">
            {{ $item->shift_penugasan ?? 'Tidak ada' }}
        </span>
    </p>

    <p class="text-xs text-gray-500 mt-1">
        Presensi tercatat:
        <span class="font-semibold text-gray-800">
            {{ $item->jadwal?->shift ?? '-' }}
        </span>
    </p>

    @if (!$item->jadwal_penugasan_id)

        <span class="inline-flex mt-2 px-2 py-1 rounded-md bg-amber-50 text-amber-700 text-xs font-semibold">
            Belum ada penugasan
        </span>

    @elseif ((int) $item->jadwal_penugasan_id !== (int) $item->jadwal_id)

        <span class="inline-flex mt-2 px-2 py-1 rounded-md bg-red-50 text-red-700 text-xs font-semibold">
            Shift tidak sesuai
        </span>

    @endif

</td>

                        {{-- WAKTU MASUK DAN PULANG --}}
                        <td class="px-5 py-4">

                            <div class="space-y-2">

                                <div>
                                    <p class="text-xs text-gray-400">
                                        Masuk
                                    </p>

                                    <p class="font-semibold text-gray-800">
                                        {{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}
                                    </p>

                                    @if ($item->foto)
                                        <a href="{{ asset('storage/' . $item->foto) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="text-xs text-indigo-600 hover:underline">
                                            Lihat foto
                                        </a>
                                    @endif
                                </div>

                                <div>
                                    <p class="text-xs text-gray-400">
                                        Pulang
                                    </p>

                                    <p class="font-semibold {{ $item->jam_pulang ? 'text-gray-800' : 'text-gray-400' }}">
                                        {{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : 'Belum pulang' }}
                                    </p>

                                    @if ($item->foto_pulang)
                                        <a href="{{ asset('storage/' . $item->foto_pulang) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="text-xs text-indigo-600 hover:underline">
                                            Lihat foto
                                        </a>
                                    @endif
                                </div>

                            </div>

                        </td>

                        {{-- STATUS KEHADIRAN --}}
                        <td class="px-5 py-4">

                            @if ($item->status === 'hadir')

                                <span class="inline-flex px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                    Hadir
                                </span>

                            @elseif ($item->status === 'terlambat')

                                <span class="inline-flex px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                    Terlambat
                                </span>

                                <p class="text-xs text-red-500 mt-1">
                                    {{ $item->menit_terlambat }} menit
                                </p>

                            @elseif ($item->status === 'izin')

                                <span class="inline-flex px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                    Izin
                                </span>

                            @elseif ($item->status === 'tidak_hadir')

                                <span class="inline-flex px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">
                                    Tidak Hadir
                                </span>

                            @else

                                <span class="text-gray-500">
                                    {{ $item->status }}
                                </span>

                            @endif

                        </td>

                        {{-- VERIFIKASI PULANG --}}
                        <td class="px-5 py-4">

                            @if ($item->status_verifikasi_pulang === 'menunggu')

                                <span class="inline-flex px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                    Menunggu
                                </span>

                            @elseif ($item->status_verifikasi_pulang === 'disetujui')

                                <span class="inline-flex px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                    Disetujui
                                </span>

                            @elseif ($item->status_verifikasi_pulang === 'ditolak')

                                <span class="inline-flex px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                    Ditolak
                                </span>

                            @elseif ($item->status_verifikasi_pulang === 'tidak_perlu')

                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    Normal
                                </span>

                            @else

                                <span class="text-xs text-gray-400">
                                    Belum pulang
                                </span>

                            @endif

                        </td>

                        {{-- AKSI --}}
                        <td class="px-5 py-4">

                            <div class="flex flex-col items-center gap-2">

                                <a href="{{ route('admin.absensi.show', $item) }}"
                                    class="w-full text-center px-3 py-2 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-200 transition">
                                    Detail
                                </a>

                                @if ($item->status_verifikasi_pulang === 'menunggu' && $item->jam_pulang)

                                    <details class="w-full">

                                        <summary class="cursor-pointer list-none text-center px-3 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold hover:bg-indigo-700 transition">
                                            Verifikasi
                                        </summary>

                                        <div class="mt-3 p-3 rounded-xl border border-gray-200 bg-slate-50 space-y-3">

                                            <p class="text-xs text-gray-600 font-semibold">
                                                Alasan: {{ $item->alasan_pulang ?? '-' }}
                                            </p>

                                            <p class="text-xs text-gray-600">
                                                {{ $item->keterangan_pulang ?? 'Tidak ada keterangan tambahan.' }}
                                            </p>

                                            {{-- SETUJUI --}}
                                            <form method="POST"
                                                action="{{ route('admin.absensi.verifikasi-pulang', $item) }}"
                                                onsubmit="return confirm('Setujui permohonan kepulangan ini?')">

                                                @csrf
                                                @method('PUT')

                                                <input type="hidden"
                                                    name="status_verifikasi_pulang"
                                                    value="disetujui">

                                                <button type="submit"
                                                    class="w-full px-3 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700 transition">
                                                    Setujui
                                                </button>

                                            </form>

                                            {{-- TOLAK --}}
                                            <form method="POST"
                                                action="{{ route('admin.absensi.verifikasi-pulang', $item) }}"
                                                onsubmit="return confirm('Tolak permohonan kepulangan ini?')">

                                                @csrf
                                                @method('PUT')

                                                <input type="hidden"
                                                    name="status_verifikasi_pulang"
                                                    value="ditolak">

                                                <textarea
                                                    name="catatan_verifikasi_pulang"
                                                    rows="2"
                                                    maxlength="1000"
                                                    required
                                                    placeholder="Wajib isi alasan penolakan..."
                                                    class="w-full rounded-lg border-gray-300 text-xs focus:border-red-500 focus:ring-red-500"></textarea>

                                                <button type="submit"
                                                    class="w-full mt-2 px-3 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 transition">
                                                    Tolak Permohonan
                                                </button>

                                            </form>

                                        </div>

                                    </details>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">

                            <div class="flex flex-col items-center gap-3">

                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center">
                                    <span class="text-xl">📋</span>
                                </div>

                                <p class="font-semibold text-gray-700">
                                    Belum ada riwayat presensi
                                </p>

                                <p class="text-sm text-gray-400">
                                    Data presensi peserta akan muncul di sini.
                                </p>

                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


{{-- PAGINATION --}}
<div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <p class="text-sm text-gray-500">
        Menampilkan
        {{ $absensi->firstItem() ?? 0 }} -
        {{ $absensi->lastItem() ?? 0 }}
        dari {{ $absensi->total() }} data
    </p>

    <div>
        {{ $absensi->links() }}
    </div>

</div>


    {{-- FOOTER --}}
    <div class="px-6 py-4 border-t border-gray-100">

        <p class="text-xs text-gray-400">
            Riwayat kehadiran peserta magang
        </p>

    </div>

</div>


        </div>
    </div>

</x-app-layout>
