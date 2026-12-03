<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-bold text-gray-900">
                Rekap Presensi
            </h2>

            <p class="text-sm text-gray-500">
                Ringkasan kehadiran intern berdasarkan periode yang dipilih.
            </p>
        </div>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- =========================================================
                FILTER
            ========================================================== --}}

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">

                <div class="px-6 py-5 border-b border-gray-100">

                    <h3 class="font-semibold text-gray-900">
                        Filter Rekap
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Pilih periode dan intern yang ingin ditampilkan.
                    </p>

                </div>

                <form
                    method="GET"
                    action="{{ route('admin.rekap.index') }}"
                    class="p-6"
                >

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                        {{-- Tanggal mulai --}}
                        <div>

                            <label
                                for="tanggal_mulai"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Tanggal Mulai
                            </label>

                            <input
                                type="date"
                                id="tanggal_mulai"
                                name="tanggal_mulai"
                                value="{{ $tanggalMulai }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                        </div>

                        {{-- Tanggal selesai --}}
                        <div>

                            <label
                                for="tanggal_selesai"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Tanggal Selesai
                            </label>

                            <input
                                type="date"
                                id="tanggal_selesai"
                                name="tanggal_selesai"
                                value="{{ $tanggalSelesai }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                        </div>

                        {{-- Intern --}}
                        <div>

                            <label
                                for="user_id"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Intern
                            </label>

                            <select
                                id="user_id"
                                name="user_id"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                                <option value="">
                                    Semua Intern
                                </option>

                                @foreach ($intern as $user)

                                    <option
                                        value="{{ $user->id }}"
                                        @selected((string) $userId === (string) $user->id)
                                    >
                                        {{ $user->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 mt-6">
    <button
        type="submit"
        class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition"
    >
        Terapkan Filter
    </button>

    <a
        href="{{ route('admin.rekap.index') }}"
        class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-200 transition"
    >
        Reset
    </a>

    <a
        href="{{ route('admin.rekap.download', [
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'user_id' => $userId,
        ]) }}"
        class="inline-flex items-center justify-center px-5 py-2.5 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700 transition"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="w-5 h-5 mr-2"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14"
            />
        </svg>

        Download Excel
    </a>
</div>

                </form>

            </div>


            {{-- =========================================================
                RINGKASAN
            ========================================================== --}}

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">

                {{-- Hadir --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">

                    <p class="text-sm text-gray-500">
                        Hadir
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $ringkasan['hadir'] }}
                    </p>

                </div>


                {{-- Terlambat --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">

                    <p class="text-sm text-gray-500">
                        Terlambat
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $ringkasan['terlambat'] }}
                    </p>

                </div>


                {{-- Izin --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">

                    <p class="text-sm text-gray-500">
                        Izin
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $ringkasan['izin'] }}
                    </p>

                </div>


                {{-- Tidak hadir --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">

                    <p class="text-sm text-gray-500">
                        Tidak Hadir
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $ringkasan['tidak_hadir'] }}
                    </p>

                </div>


                {{-- Menit terlambat --}}
                <div class="col-span-2 md:col-span-1 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">

                    <p class="text-sm text-gray-500">
                        Menit Terlambat
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $ringkasan['total_terlambat'] }}
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Total periode
                    </p>

                </div>

            </div>


            {{-- =========================================================
                PERIODE
            ========================================================== --}}

            <div class="bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                    <div>

                        <p class="text-sm font-semibold text-gray-800">
                            Periode Rekap
                        </p>

                        <p class="text-sm text-gray-500 mt-1">

                            {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }}

                            -

                            {{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') }}

                        </p>

                    </div>


                    @if ($userId)

                        @php
                            $internTerpilih = $intern->firstWhere('id', $userId);
                        @endphp

                        @if ($internTerpilih)

                            <div class="text-sm text-gray-600">

                                Intern:

                                <span class="font-semibold text-gray-900">
                                    {{ $internTerpilih->name }}
                                </span>

                            </div>

                        @endif

                    @else

                        <div class="text-sm text-gray-600">

                            Menampilkan:

                            <span class="font-semibold text-gray-900">
                                Semua Intern
                            </span>

                        </div>

                    @endif

                </div>

            </div>


            {{-- =========================================================
                REKAP PER INTERN
            ========================================================== --}}

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-100">

                    <h3 class="font-semibold text-gray-900">
                        Rekap Per Intern
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Perbandingan jadwal dengan data presensi yang tercatat.
                    </p>

                </div>


                @if ($rekap->count())

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-100">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Intern
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Jadwal
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Sudah Lewat
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Hadir
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Terlambat
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Izin
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Tidak Hadir
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Belum Presensi
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Mendatang
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Menit Terlambat
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-100">

                                @foreach ($rekap as $item)

                                    <tr class="hover:bg-gray-50 transition">

                                        {{-- Nama intern --}}
                                        <td class="px-6 py-4">

                                            <div class="flex items-center gap-3">

                                                @if ($item->foto)

                                                    <img
                                                        src="{{ asset('storage/' . $item->foto) }}"
                                                        alt="{{ $item->name }}"
                                                        class="w-10 h-10 rounded-full object-cover border border-gray-200"
                                                    >

                                                @else

                                                    <div class="w-10 h-10 rounded-full bg-gray-900 text-white flex items-center justify-center font-semibold">

                                                        {{ strtoupper(substr($item->name, 0, 1)) }}

                                                    </div>

                                                @endif


                                                <div>

                                                    <p class="font-semibold text-gray-900">
                                                        {{ $item->name }}
                                                    </p>

                                                    <p class="text-xs text-gray-500">
                                                        {{ $item->email }}
                                                    </p>

                                                </div>

                                            </div>

                                        </td>


                                        {{-- Total jadwal --}}
                                        <td class="px-6 py-4 text-center">

                                            <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold">

                                                {{ $item->jumlah_jadwal }}

                                            </span>

                                        </td>


                                        {{-- Jadwal yang sudah lewat --}}
                                        <td class="px-6 py-4 text-center">

                                            <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold">

                                                {{ $item->jumlah_jadwal_selesai }}

                                            </span>

                                        </td>


                                        {{-- Hadir --}}
                                        <td class="px-6 py-4 text-center">

                                            <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-green-50 text-green-700 text-sm font-semibold">

                                                {{ $item->jumlah_hadir }}

                                            </span>

                                        </td>


                                        {{-- Terlambat --}}
                                        <td class="px-6 py-4 text-center">

                                            <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-yellow-50 text-yellow-700 text-sm font-semibold">

                                                {{ $item->jumlah_terlambat }}

                                            </span>

                                        </td>


                                        {{-- Izin --}}
                                        <td class="px-6 py-4 text-center">

                                            <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-blue-50 text-blue-700 text-sm font-semibold">

                                                {{ $item->jumlah_izin }}

                                            </span>

                                        </td>


                                        {{-- Tidak hadir --}}
                                        <td class="px-6 py-4 text-center">

                                            <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-red-50 text-red-700 text-sm font-semibold">

                                                {{ $item->jumlah_tidak_hadir }}

                                            </span>

                                        </td>


                                        {{-- Belum presensi --}}
                                        <td class="px-6 py-4 text-center">

                                            @if ($item->jumlah_belum_absen > 0)

                                                <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-orange-50 text-orange-700 text-sm font-semibold">

                                                    {{ $item->jumlah_belum_absen }}

                                                </span>

                                            @else

                                                <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-green-50 text-green-700 text-sm font-semibold">

                                                    0

                                                </span>

                                            @endif

                                        </td>


                                        {{-- Jadwal mendatang --}}
                                        <td class="px-6 py-4 text-center">

                                            <span class="inline-flex items-center justify-center min-w-10 px-3 py-1 rounded-lg bg-purple-50 text-purple-700 text-sm font-semibold">

                                                {{ $item->jumlah_jadwal_mendatang }}

                                            </span>

                                        </td>


                                        {{-- Total menit terlambat --}}
                                        <td class="px-6 py-4 text-center">

                                            <span class="text-sm font-semibold text-gray-900">

                                                {{ $item->total_menit_terlambat ?? 0 }}

                                                menit

                                            </span>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="px-6 py-14 text-center">

                        <div class="w-14 h-14 mx-auto rounded-2xl bg-gray-100 flex items-center justify-center">

                            <span class="text-2xl text-gray-400">
                                📊
                            </span>

                        </div>

                        <h3 class="mt-4 font-semibold text-gray-900">
                            Belum ada data rekap
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Tidak ditemukan data intern pada periode yang dipilih.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>