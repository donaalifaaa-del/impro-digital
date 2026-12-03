<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center gap-4">

            <a
                href="{{ route('admin.intern.show', $user) }}"
                class="w-10 h-10 rounded-xl border border-gray-200 bg-white flex items-center justify-center text-gray-500 hover:bg-gray-50 hover:text-gray-800 transition"
            >
                ←
            </a>

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Edit Intern
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Perbarui informasi peserta magang.
                </p>
            </div>

        </div>

    </x-slot>


    <div class="py-8 bg-gray-50 min-h-[calc(100vh-65px)]">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <form
                method="POST"
                action="{{ route('admin.intern.update', $user) }}"
                enctype="multipart/form-data"
                class="space-y-6"
            >

                @csrf
                @method('PUT')


                {{-- Informasi Akun --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">

                        <h3 class="font-semibold text-gray-900">
                            Informasi Akun
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Informasi login peserta magang.
                        </p>

                    </div>


                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

                        {{-- Nama --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                            @error('name')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                            @error('email')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Password --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                placeholder="Kosongkan jika tidak diubah"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                            <p class="mt-1 text-xs text-gray-400">
                                Kosongkan jika password tidak ingin diubah.
                            </p>

                            @error('password')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Konfirmasi Password --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Konfirmasi Password Baru
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                placeholder="Ulangi password baru"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >
                        </div>

                    </div>

                </div>


                {{-- Profil --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">

                        <h3 class="font-semibold text-gray-900">
                            Profil
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Informasi identitas peserta magang.
                        </p>

                    </div>


                    <div class="p-6">

                        {{-- Foto --}}
                        <div class="mb-6">

                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                Foto Profil
                            </label>

                            <div class="flex items-center gap-4">

                                @if ($user->foto)

                                    <img
                                        src="{{ asset('storage/' . $user->foto) }}"
                                        alt="{{ $user->name }}"
                                        class="w-20 h-20 rounded-2xl object-cover border border-gray-200"
                                    >

                                @else

                                    <div
                                        class="w-20 h-20 rounded-2xl bg-gray-900 text-white flex items-center justify-center text-2xl font-bold"
                                    >
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                @endif

                                <div class="flex-1">

                                    <input
                                        type="file"
                                        name="foto"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        class="block w-full text-sm text-gray-600"
                                    >

                                    <p class="mt-1 text-xs text-gray-400">
                                        JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                                    </p>

                                    @error('foto')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>

                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                            {{-- Sekolah --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Asal Sekolah / Kampus
                                </label>

                                <input
                                    type="text"
                                    name="asal_sekolah"
                                    value="{{ old('asal_sekolah', $user->asal_sekolah) }}"
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                >
                            </div>


                            {{-- Jurusan --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Jurusan
                                </label>

                                <input
                                    type="text"
                                    name="jurusan"
                                    value="{{ old('jurusan', $user->jurusan) }}"
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                >
                            </div>


                            {{-- NIS/NIM --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    NIS / NIM
                                </label>

                                <input
                                    type="text"
                                    name="nis_nim"
                                    value="{{ old('nis_nim', $user->nis_nim) }}"
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                >
                            </div>


                            {{-- No HP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    No. HP
                                </label>

                                <input
                                    type="text"
                                    name="no_hp"
                                    value="{{ old('no_hp', $user->no_hp) }}"
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                >
                            </div>


                            {{-- Tanggal Lahir --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Tanggal Lahir
                                </label>

                                <input
                                    type="date"
                                    name="tanggal_lahir"
                                    value="{{ old('tanggal_lahir', $user->tanggal_lahir?->format('Y-m-d')) }}"
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                >
                            </div>


                            {{-- Alamat --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Alamat
                                </label>

                                <textarea
                                    name="alamat"
                                    rows="3"
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                >{{ old('alamat', $user->alamat) }}</textarea>
                            </div>

                        </div>

                    </div>

                </div>


                {{-- Periode Magang --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">

                        <h3 class="font-semibold text-gray-900">
                            Periode Magang
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Atur periode pelaksanaan magang.
                        </p>

                    </div>


                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

                        {{-- Mulai --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Mulai Magang
                            </label>

                            <input
                                type="date"
                                name="mulai_magang"
                                value="{{ old('mulai_magang', $user->mulai_magang?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                        </div>


                        {{-- Selesai --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Selesai Magang
                            </label>

                            <input
                                type="date"
                                name="selesai_magang"
                                value="{{ old('selesai_magang', $user->selesai_magang?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                        </div>

                    </div>

                </div>


                {{-- Tombol --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">

                    <a
                        href="{{ route('admin.intern.show', $user) }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 bg-white border border-gray-300 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-900 text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>