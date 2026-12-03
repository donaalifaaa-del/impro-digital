<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Presensi Manual
            </h2>

            <div class="mb-6">
    <a
        href="{{ route('admin.absensi.index') }}"
        class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-gray-900 transition"
    >
        ← Kembali ke Presensi
    </a>
</div>

            <p class="text-sm text-gray-500 mt-1">
                Catat izin atau ketidakhadiran intern secara manual.
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-[calc(100vh-65px)]">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-5">
                    <div class="flex gap-3">
                        <div class="text-red-500 text-lg">
                            ⚠
                        </div>

                        <div>
                            <p class="font-semibold text-red-800">
                                Ada data yang perlu diperbaiki.
                            </p>

                            <ul class="mt-2 text-sm text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">
                        Data Presensi
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Pilih intern, tanggal, shift, dan status presensi.
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.absensi.store-manual') }}"
                    class="p-6 space-y-6"
                >
                    @csrf

                    {{-- Intern --}}
                    <div>
                        <label
                            for="user_id"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Intern
                        </label>

                        <select
                            id="user_id"
                            name="user_id"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >
                            <option value="">
                                Pilih Intern
                            </option>

                            @foreach ($intern as $user)
                                <option
                                    value="{{ $user->id }}"
                                    @selected(old('user_id') == $user->id)
                                >
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tanggal --}}
                    <div>
                        <label
                            for="tanggal"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Tanggal
                        </label>

                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >
                    </div>

                    {{-- Jadwal --}}
                    <div>
                        <label
                            for="jadwal_id"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Shift / Jadwal
                        </label>

                        <select
                            id="jadwal_id"
                            name="jadwal_id"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >
                            <option value="">
                                Pilih Shift
                            </option>

                            @foreach ($jadwal as $item)
                                <option
                                    value="{{ $item->id }}"
                                    @selected(old('jadwal_id') == $item->id)
                                >
                                    {{ $item->hari }}
                                    — {{ $item->shift }}
                                    ({{ $item->jam_mulai }} - {{ $item->jam_selesai }})
                                </option>
                            @endforeach
                        </select>

                        <p class="text-xs text-gray-400 mt-2">
                            Pilih shift sesuai dengan tanggal presensi.
                        </p>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label
                            for="status"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Status Presensi
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >
                            <option value="">
                                Pilih Status
                            </option>

                            <option
                                value="izin"
                                @selected(old('status') === 'izin')
                            >
                                Izin
                            </option>

                            <option
                                value="tidak_hadir"
                                @selected(old('status') === 'tidak_hadir')
                            >
                                Tidak Hadir
                            </option>
                        </select>
                    </div>

                    {{-- Info --}}
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                        <div class="flex gap-3">
                            <div class="text-gray-500">
                                ℹ
                            </div>

                            <div class="text-sm text-gray-600">
                                <p class="font-semibold text-gray-800 mb-1">
                                    Catatan
                                </p>

                                <p>
                                    Presensi manual digunakan untuk mencatat
                                    <strong>izin</strong> atau
                                    <strong>tidak hadir</strong>.
                                    Data ini tidak memerlukan foto, GPS,
                                    maupun jam masuk.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2">

                        <a
                            href="{{ route('admin.absensi.index') }}"
                            class="inline-flex items-center justify-center px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition"
                        >
                            Simpan Presensi
                        </button>

                    </div>

                </form>
            </div>

        </div>

    </div>

</x-app-layout>