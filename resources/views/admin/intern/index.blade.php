<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Data Intern
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola data peserta magang.
                </p>
            </div>

            <a
                href="{{ route('admin.intern.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-900 text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition"
            >
                <span class="text-lg leading-none">+</span>
                Tambah Intern
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-[calc(100vh-65px)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Total Intern
                    </p>

                    <div class="flex items-end justify-between mt-2">
                        <h3 class="text-3xl font-bold text-gray-900">
                            {{ $intern->count() }}
                        </h3>

                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            👥
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Data Lengkap
                    </p>

                    <div class="flex items-end justify-between mt-2">
                        <h3 class="text-3xl font-bold text-gray-900">
                            {{ $intern->filter(fn ($user) => $user->asal_sekolah && $user->jurusan && $user->nis_nim)->count() }}
                        </h3>

                        <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                            ✓
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Belum Lengkap
                    </p>

                    <div class="flex items-end justify-between mt-2">
                        <h3 class="text-3xl font-bold text-gray-900">
                            {{ $intern->filter(fn ($user) => !$user->asal_sekolah || !$user->jurusan || !$user->nis_nim)->count() }}
                        </h3>

                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                            !
                        </div>
                    </div>
                </div>

            </div>


            {{-- Tabel --}}
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                {{-- Header tabel --}}
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                        <div>
                            <h3 class="font-semibold text-gray-900">
                                Daftar Intern
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Seluruh peserta magang yang terdaftar.
                            </p>
                        </div>

                        <div class="text-sm text-gray-500">
                            {{ $intern->count() }} peserta
                        </div>

                    </div>
                </div>


                {{-- Isi --}}
                @if ($intern->count())

                    <div class="overflow-x-auto">

                        <table class="w-full text-sm">

                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">

                                    <th class="px-6 py-4">
                                        Intern
                                    </th>

                                    <th class="px-6 py-4">
                                        Sekolah / Kampus
                                    </th>

                                    <th class="px-6 py-4">
                                        Jurusan
                                    </th>

                                    <th class="px-6 py-4">
                                        NIS / NIM
                                    </th>

                                    <th class="px-6 py-4">
                                        No. HP
                                    </th>

                                    <th class="px-6 py-4 text-right">
                                        Aksi
                                    </th>

                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach ($intern as $user)

                                    <tr class="hover:bg-gray-50 transition">

                                        {{-- Intern --}}
                                        <td class="px-6 py-4">

                                            <div class="flex items-center gap-3 min-w-[220px]">

                                                @if ($user->foto)

                                                    <img
                                                        src="{{ asset('storage/' . $user->foto) }}"
                                                        alt="{{ $user->name }}"
                                                        class="w-11 h-11 rounded-full object-cover border border-gray-200"
                                                    >

                                                @else

                                                    <div class="w-11 h-11 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>

                                                @endif

                                                <div class="min-w-0">

                                                    <div class="font-semibold text-gray-900 truncate">
                                                        {{ $user->name }}
                                                    </div>

                                                    <div class="text-xs text-gray-500 truncate">
                                                        {{ $user->email }}
                                                    </div>

                                                </div>

                                            </div>

                                        </td>


                                        {{-- Sekolah --}}
                                        <td class="px-6 py-4">

                                            <div class="text-gray-800">
                                                {{ $user->asal_sekolah ?: '-' }}
                                            </div>

                                        </td>


                                        {{-- Jurusan --}}
                                        <td class="px-6 py-4">

                                            <div class="text-gray-800">
                                                {{ $user->jurusan ?: '-' }}
                                            </div>

                                        </td>


                                        {{-- NIS / NIM --}}
                                        <td class="px-6 py-4">

                                            <span class="text-gray-700">
                                                {{ $user->nis_nim ?: '-' }}
                                            </span>

                                        </td>


                                        {{-- No HP --}}
                                        <td class="px-6 py-4">

                                            <span class="text-gray-700">
                                                {{ $user->no_hp ?: '-' }}
                                            </span>

                                        </td>


                                        {{-- Aksi --}}
                                        <td class="px-6 py-4">

                                            <div class="flex items-center justify-end gap-2">

                                                <a
                                                    href="{{ route('admin.intern.show', $user) }}"
                                                    class="px-3 py-2 text-xs font-semibold text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition"
                                                >
                                                    Detail
                                                </a>

                                                <a
                                                    href="{{ route('admin.intern.edit', $user) }}"
                                                    class="px-3 py-2 text-xs font-semibold text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.intern.destroy', $user) }}"
                                                    onsubmit="return confirm('Yakin ingin menghapus data intern ini? Data yang sudah dihapus tidak dapat dikembalikan.');"
                                                    >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="px-3 py-2 text-xs font-semibold text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition"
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

                    {{-- Empty state --}}
                    <div class="px-6 py-16 text-center">

                        <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-100 flex items-center justify-center text-2xl">
                            👥
                        </div>

                        <h3 class="mt-4 text-lg font-semibold text-gray-900">
                            Belum ada data intern
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Belum ada peserta magang yang terdaftar di sistem.
                        </p>

                    </div>

                @endif

            </div>

        </div>
    </div>
</x-app-layout>