<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Belum Presensi
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Peserta yang belum melakukan presensi pada jadwal yang sudah selesai
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>

                    <p class="text-sm font-semibold text-orange-600">
                        Kehadiran
                    </p>

                    <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Belum Presensi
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

                    <div class="w-11 h-11 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl">
                        !
                    </div>

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Belum Presensi
                        </p>

                        <p class="mt-1 text-2xl font-extrabold text-orange-600">
                            {{ $belumAbsen->count() }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- DAFTAR --}}
            <div class="mt-6">

                @if ($belumAbsen->count())

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                        <div class="px-6 py-5 border-b border-slate-100">

                            <h2 class="font-bold text-slate-900">
                                Peserta Belum Presensi
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Hanya jadwal yang sudah melewati waktunya yang ditampilkan.
                            </p>

                        </div>


                        <div class="divide-y divide-slate-100">

                            @foreach ($belumAbsen as $data)

                                <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center gap-4">

                                    {{-- FOTO --}}
                                    <div class="shrink-0">

                                        @if ($data['user']->foto)

                                            <img
                                                src="{{ asset('storage/' . $data['user']->foto) }}"
                                                alt="{{ $data['user']->name }}"
                                                class="w-12 h-12 rounded-xl object-cover"
                                            >

                                        @else

                                            <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                                                {{ strtoupper(substr($data['user']->name, 0, 1)) }}
                                            </div>

                                        @endif

                                    </div>


                                    {{-- INFORMASI --}}
                                    <div class="flex-1 min-w-0">

                                        <p class="font-semibold text-slate-800">
                                            {{ $data['user']->name }}
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $data['user']->asal_sekolah ?: 'Sekolah belum diisi' }}
                                        </p>

                                        <div class="mt-2 flex flex-wrap gap-2">

                                            <span class="inline-flex items-center rounded-full bg-orange-50 text-orange-700 px-3 py-1 text-xs font-semibold">
                                                ! Belum Presensi
                                            </span>

                                            <span class="inline-flex items-center rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold">
                                                {{ $data['jadwal']->shift ?? $data['jadwal']->nama ?? 'Shift' }}
                                            </span>

                                            <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-600 px-3 py-1 text-xs font-semibold">
                                                {{ $data['jadwal']->jam_mulai }} - {{ $data['jadwal']->jam_selesai }}
                                            </span>

                                        </div>

                                    </div>


                                    {{-- ACTION --}}
                                    <div class="shrink-0">

                                        <a
                                            href="{{ route('admin.absensi.create') }}"
                                            class="inline-flex items-center justify-center px-4 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition"
                                        >
                                            Catat Presensi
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

                            <div class="mx-auto w-14 h-14 rounded-2xl bg-green-100 text-green-600 flex items-center justify-center text-2xl">
                                ✓
                            </div>

                            <p class="mt-4 font-semibold text-slate-700">
                                Semua peserta sudah tercatat
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Tidak ada peserta yang belum presensi pada jadwal yang sudah selesai.
                            </p>

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>