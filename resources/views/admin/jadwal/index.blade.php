<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Kelola Jadwal
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Atur jadwal dan shift kerja peserta magang.
                </p>
            </div>

            <a
                href="{{ route('admin.jadwal.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition"
            >
                <span class="text-lg leading-none">+</span>
                Tambah Jadwal
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
                            <svg
                                class="w-5 h-5 text-green-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                        </div>

                        <div>
                            <p class="font-semibold text-green-800">
                                Berhasil
                            </p>

                            <p class="text-sm text-green-700 mt-0.5">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Notifikasi error --}}
            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center">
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
                                Gagal
                            </p>

                            <p class="text-sm text-red-700 mt-0.5">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">
                                Total Jadwal
                            </p>

                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                {{ $jadwal->count() }}
                            </p>
                        </div>

                        <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center">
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
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">
                                Hari Aktif
                            </p>

                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                {{ $jadwal->pluck('hari')->unique()->count() }}
                            </p>
                        </div>

                        <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center">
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
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">
                                Shift
                            </p>

                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                {{ $jadwal->pluck('shift')->unique()->count() }}
                            </p>
                        </div>

                        <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center">
                            <svg
                                class="w-5 h-5 text-purple-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Tabel jadwal --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">
                        Daftar Jadwal
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Jadwal kerja yang digunakan untuk sistem presensi.
                    </p>
                </div>

                @if ($jadwal->count())
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100">
                                    <th class="px-6 py-4 text-left font-semibold text-gray-600">
                                        Hari
                                    </th>

                                    <th class="px-6 py-4 text-left font-semibold text-gray-600">
                                        Shift
                                    </th>

                                    <th class="px-6 py-4 text-left font-semibold text-gray-600">
                                        Jam Kerja
                                    </th>

                                    <th class="px-6 py-4 text-left font-semibold text-gray-600">
                                        Waktu Buka Presensi
                                    </th>

                                    <th class="px-6 py-4 text-right font-semibold text-gray-600">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @foreach ($jadwal as $item)

                                    @php
                                        $jamBuka = \Carbon\Carbon::parse($item->jam_mulai)
                                            ->subHour()
                                            ->format('H:i');

                                        $jamMulai = \Carbon\Carbon::parse($item->jam_mulai)
                                            ->format('H:i');

                                        $jamSelesai = \Carbon\Carbon::parse($item->jam_selesai)
                                            ->format('H:i');
                                    @endphp

                                    <tr class="hover:bg-gray-50 transition">

                                        {{-- Hari --}}
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-gray-900">
                                                {{ $item->hari }}
                                            </div>
                                        </td>

                                        {{-- Shift --}}
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-700 font-medium">
                                                {{ $item->shift }}
                                            </span>
                                        </td>

                                        {{-- Jam kerja --}}
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-gray-900">
                                                {{ $jamMulai }} – {{ $jamSelesai }}
                                            </div>

                                            <div class="text-xs text-gray-500 mt-1">
                                                Durasi kerja
                                            </div>
                                        </td>

                                        {{-- Waktu buka --}}
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center">
                                                    <svg
                                                        class="w-4 h-4 text-green-600"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        viewBox="0 0 24 24"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                                        />
                                                    </svg>
                                                </div>

                                                <div>
                                                    <div class="font-semibold text-gray-900">
                                                        {{ $jamBuka }}
                                                    </div>

                                                    <div class="text-xs text-gray-500">
                                                        1 jam sebelum mulai
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-end gap-2">

                                                {{-- Edit --}}
                                                <a
                                                    href="{{ route('admin.jadwal.edit', $item) }}"
                                                    class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold hover:bg-gray-200 transition"
                                                >
                                                    Edit
                                                </a>

                                                {{-- Hapus --}}
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.jadwal.destroy', $item) }}"
                                                    onsubmit="return confirm('Yakin ingin menghapus jadwal {{ $item->hari }} - {{ $item->shift }}?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100 transition"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else

                    {{-- Kondisi kosong --}}
                    <div class="px-6 py-16 text-center">

                        <div class="mx-auto w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center">
                            <svg
                                class="w-8 h-8 text-gray-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                />
                            </svg>
                        </div>

                        <h3 class="mt-5 font-semibold text-gray-900">
                            Belum ada jadwal
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Tambahkan jadwal kerja untuk mulai menggunakan sistem presensi.
                        </p>

                        <a
                            href="{{ route('admin.jadwal.create') }}"
                            class="inline-flex items-center gap-2 mt-5 px-4 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition"
                        >
                            <span class="text-lg leading-none">+</span>
                            Tambah Jadwal
                        </a>

                    </div>

                @endif

            </div>

        </div>
    </div>
</x-app-layout>