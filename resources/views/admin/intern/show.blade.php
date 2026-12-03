<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center gap-4">

            <a
                href="{{ route('admin.intern.index') }}"
                class="w-10 h-10 rounded-xl border border-gray-200 bg-white flex items-center justify-center text-gray-500 hover:bg-gray-50 hover:text-gray-800 transition"
            >
                ←
            </a>

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Detail Intern
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Informasi lengkap peserta magang.
                </p>
            </div>

        </div>

    </x-slot>


    <div class="py-8 bg-gray-50 min-h-[calc(100vh-65px)]">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- Profile Header --}}
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">

                <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                    {{-- Foto --}}
                    @if ($user->foto)

                        <img
                            src="{{ asset('storage/' . $user->foto) }}"
                            alt="{{ $user->name }}"
                            class="w-24 h-24 rounded-2xl object-cover border border-gray-200"
                        >

                    @else

                        <div
                            class="w-24 h-24 rounded-2xl bg-gray-900 text-white flex items-center justify-center text-3xl font-bold"
                        >
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                    @endif


                    {{-- Identitas --}}
                    <div class="flex-1">

                        <div class="flex flex-wrap items-center gap-2">

                            <h1 class="text-2xl font-bold text-gray-900">
                                {{ $user->name }}
                            </h1>

                            <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold">
                                Intern
                            </span>

                        </div>

                        <p class="text-gray-500 mt-1">
                            {{ $user->email }}
                        </p>

                        @if ($user->jurusan)
                            <p class="text-sm text-gray-400 mt-2">
                                {{ $user->jurusan }}
                            </p>
                        @endif

                    </div>

                </div>

            </div>


            {{-- Data Pribadi --}}
            <div class="mt-6 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-100">

                    <h3 class="font-semibold text-gray-900">
                        Data Pribadi
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Informasi identitas peserta magang.
                    </p>

                </div>


                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">

                    {{-- Nama --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Nama Lengkap
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $user->name }}
                        </p>
                    </div>


                    {{-- Email --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Email
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900 break-all">
                            {{ $user->email }}
                        </p>
                    </div>


                    {{-- NIS/NIM --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            NIS / NIM
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $user->nis_nim ?: '-' }}
                        </p>
                    </div>


                    {{-- No HP --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            No. HP
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $user->no_hp ?: '-' }}
                        </p>
                    </div>


                    {{-- Asal Sekolah --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Asal Sekolah / Kampus
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $user->asal_sekolah ?: '-' }}
                        </p>
                    </div>


                    {{-- Jurusan --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Jurusan
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $user->jurusan ?: '-' }}
                        </p>
                    </div>


                    {{-- Tanggal Lahir --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Tanggal Lahir
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $user->tanggal_lahir ? $user->tanggal_lahir->format('d F Y') : '-' }}
                        </p>
                    </div>


                    {{-- Alamat --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Alamat
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $user->alamat ?: '-' }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- Periode Magang --}}
            <div class="mt-6 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-100">

                    <h3 class="font-semibold text-gray-900">
                        Periode Magang
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Informasi waktu pelaksanaan magang.
                    </p>

                </div>


                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

                    {{-- Mulai --}}
                    <div class="rounded-xl bg-gray-50 border border-gray-100 p-5">

                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Mulai Magang
                        </p>

                        <p class="mt-2 text-lg font-semibold text-gray-900">

                            {{ $user->mulai_magang
                                ? $user->mulai_magang->format('d F Y')
                                : '-' }}

                        </p>

                    </div>


                    {{-- Selesai --}}
                    <div class="rounded-xl bg-gray-50 border border-gray-100 p-5">

                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Selesai Magang
                        </p>

                        <p class="mt-2 text-lg font-semibold text-gray-900">

                            {{ $user->selesai_magang
                                ? $user->selesai_magang->format('d F Y')
                                : '-' }}

                        </p>

                    </div>

                </div>

            </div>


            {{-- Tombol --}}
            <div class="mt-6 flex flex-col sm:flex-row justify-end gap-3">

    <a
        href="{{ route('admin.intern.index') }}"
        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-gray-300 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition"
    >
        ← Kembali
    </a>

    <a
        href="{{ route('admin.intern.edit', $user) }}"
        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gray-900 text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition"
    >
        ✎ Edit Intern
    </a>

</div>

            </div>

        </div>

    </div>

</x-app-layout>