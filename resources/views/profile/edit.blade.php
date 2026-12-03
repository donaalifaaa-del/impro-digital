<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-900">
                Profile
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Kelola informasi akun dan data pribadi Anda.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- NOTIFIKASI --}}
            @if (session('status') === 'profile-updated')
                <div class="rounded-2xl border border-green-200 bg-green-50 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
                            <svg
                                class="w-5 h-5 text-green-600"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                        </div>

                        <div>
                            <p class="font-semibold text-green-800">
                                Profile berhasil diperbarui.
                            </p>

                            <p class="text-sm text-green-700 mt-0.5">
                                Perubahan data Anda sudah berhasil disimpan.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- PROFILE ADMIN --}}
            @if ($user->peran === 'admin')

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                    {{-- HEADER PROFILE --}}
                    <div class="px-6 py-6 border-b border-gray-100">
                        <div class="flex items-center gap-4">

                            @if ($user->foto)
                                <img
                                    src="{{ asset('storage/' . $user->foto) }}"
                                    alt="{{ $user->name }}"
                                    class="w-16 h-16 rounded-2xl object-cover border border-gray-200"
                                >
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-gray-900 text-white flex items-center justify-center text-xl font-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif

                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    {{ $user->name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    {{ $user->email }}
                                </p>

                                <span class="inline-flex mt-2 px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold">
                                    Administrator
                                </span>
                            </div>

                        </div>
                    </div>

                    {{-- FORM ADMIN --}}
                    <form
                        method="POST"
                        action="{{ route('profile.update') }}"
                        enctype="multipart/form-data"
                        class="p-6 space-y-6"
                    >
                        @csrf
                        @method('PATCH')

                        {{-- DATA AKUN --}}
                        <div>
                            <h4 class="font-semibold text-gray-900">
                                Informasi Akun
                            </h4>

                            <p class="text-sm text-gray-500 mt-1">
                                Informasi dasar akun administrator.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- NAMA --}}
                            <div>
                                <label
                                    for="name"
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                >
                                    Nama
                                </label>

                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $user->name) }}"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                >

                                @error('name')
                                    <p class="text-sm text-red-600 mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- EMAIL --}}
                            <div>
                                <label
                                    for="email"
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                >
                                    Email
                                </label>

                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email', $user->email) }}"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                >

                                @error('email')
                                    <p class="text-sm text-red-600 mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                        </div>

                        {{-- FOTO --}}
                        <div>
                            <label
                                for="foto"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Foto Profile
                            </label>

                            <input
                                id="foto"
                                name="foto"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="block w-full text-sm text-gray-600
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-xl file:border-0
                                file:text-sm file:font-semibold
                                file:bg-gray-100 file:text-gray-700
                                hover:file:bg-gray-200"
                            >

                            <p class="text-xs text-gray-400 mt-2">
                                JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            </p>

                            @error('foto')
                                <p class="text-sm text-red-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="pt-5 border-t border-gray-100">
                            <h4 class="font-semibold text-gray-900">
                                Ganti Password
                            </h4>

                            <p class="text-sm text-gray-500 mt-1 mb-5">
                                Kosongkan jika tidak ingin mengganti password.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>
                                    <label
                                        for="password"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Password Baru
                                    </label>

                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        autocomplete="new-password"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >

                                    @error('password')
                                        <p class="text-sm text-red-600 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label
                                        for="password_confirmation"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Konfirmasi Password
                                    </label>

                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        autocomplete="new-password"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                            </div>
                        </div>

                        {{-- TOMBOL --}}
                        <div class="flex justify-end pt-5 border-t border-gray-100">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition"
                            >
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>

            {{-- PROFILE INTERN --}}
            @else

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                    {{-- HEADER PROFILE --}}
                    <div class="px-6 py-6 border-b border-gray-100">
                        <div class="flex items-center gap-4">

                            @if ($user->foto)
                                <img
                                    src="{{ asset('storage/' . $user->foto) }}"
                                    alt="{{ $user->name }}"
                                    class="w-16 h-16 rounded-2xl object-cover border border-gray-200"
                                >
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-gray-900 text-white flex items-center justify-center text-xl font-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif

                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    {{ $user->name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    {{ $user->email }}
                                </p>

                                <span class="inline-flex mt-2 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                                    Intern
                                </span>
                            </div>

                        </div>
                    </div>

                    {{-- FORM INTERN --}}
                    <form
                        method="POST"
                        action="{{ route('profile.update') }}"
                        enctype="multipart/form-data"
                        class="p-6 space-y-8"
                    >
                        @csrf
                        @method('PATCH')

                        {{-- AKUN --}}
                        <div>
                            <h4 class="font-semibold text-gray-900">
                                Informasi Akun
                            </h4>

                            <p class="text-sm text-gray-500 mt-1 mb-5">
                                Informasi dasar akun Anda.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>
                                    <label
                                        for="name"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Nama
                                    </label>

                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ old('name', $user->name) }}"
                                        required
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >

                                    @error('name')
                                        <p class="text-sm text-red-600 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label
                                        for="email"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Email
                                    </label>

                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email', $user->email) }}"
                                        required
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >

                                    @error('email')
                                        <p class="text-sm text-red-600 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        {{-- DATA PROFILE --}}
                        <div class="pt-6 border-t border-gray-100">

                            <h4 class="font-semibold text-gray-900">
                                Data Profile
                            </h4>

                            <p class="text-sm text-gray-500 mt-1 mb-5">
                                Lengkapi data pribadi dan data sekolah.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>
                                    <label
                                        for="asal_sekolah"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Asal Sekolah
                                    </label>

                                    <input
                                        id="asal_sekolah"
                                        name="asal_sekolah"
                                        type="text"
                                        value="{{ old('asal_sekolah', $user->asal_sekolah) }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                                <div>
                                    <label
                                        for="jurusan"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Jurusan
                                    </label>

                                    <input
                                        id="jurusan"
                                        name="jurusan"
                                        type="text"
                                        value="{{ old('jurusan', $user->jurusan) }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                                <div>
                                    <label
                                        for="nis_nim"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        NIS / NIM
                                    </label>

                                    <input
                                        id="nis_nim"
                                        name="nis_nim"
                                        type="text"
                                        value="{{ old('nis_nim', $user->nis_nim) }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                                <div>
                                    <label
                                        for="no_hp"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        No. HP
                                    </label>

                                    <input
                                        id="no_hp"
                                        name="no_hp"
                                        type="text"
                                        value="{{ old('no_hp', $user->no_hp) }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                                <div>
                                    <label
                                        for="tanggal_lahir"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Tanggal Lahir
                                    </label>

                                    <input
                                        id="tanggal_lahir"
                                        name="tanggal_lahir"
                                        type="date"
                                        value="{{ old('tanggal_lahir', optional($user->tanggal_lahir)->format('Y-m-d')) }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                                <div>
                                    <label
                                        for="foto"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Foto Profile
                                    </label>

                                    <input
                                        id="foto"
                                        name="foto"
                                        type="file"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        class="block w-full text-sm text-gray-600
                                        file:mr-4 file:py-2.5 file:px-4
                                        file:rounded-xl file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-gray-100 file:text-gray-700
                                        hover:file:bg-gray-200"
                                    >

                                    <p class="text-xs text-gray-400 mt-2">
                                        Maksimal 5 MB.
                                    </p>
                                </div>

                                <div class="md:col-span-2">
                                    <label
                                        for="alamat"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Alamat
                                    </label>

                                    <textarea
                                        id="alamat"
                                        name="alamat"
                                        rows="3"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >{{ old('alamat', $user->alamat) }}</textarea>
                                </div>

                            </div>
                        </div>

                        {{-- PERIODE MAGANG --}}
                        <div class="pt-6 border-t border-gray-100">

                            <h4 class="font-semibold text-gray-900">
                                Periode Magang
                            </h4>

                            <p class="text-sm text-gray-500 mt-1 mb-5">
                                Tentukan periode pelaksanaan magang.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>
                                    <label
                                        for="mulai_magang"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Mulai Magang
                                    </label>

                                    <input
                                        id="mulai_magang"
                                        name="mulai_magang"
                                        type="date"
                                        value="{{ old('mulai_magang', optional($user->mulai_magang)->format('Y-m-d')) }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                                <div>
                                    <label
                                        for="selesai_magang"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Selesai Magang
                                    </label>

                                    <input
                                        id="selesai_magang"
                                        name="selesai_magang"
                                        type="date"
                                        value="{{ old('selesai_magang', optional($user->selesai_magang)->format('Y-m-d')) }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                            </div>
                        </div>

                        {{-- PASSWORD --}}
                        <div class="pt-6 border-t border-gray-100">

                            <h4 class="font-semibold text-gray-900">
                                Ganti Password
                            </h4>

                            <p class="text-sm text-gray-500 mt-1 mb-5">
                                Kosongkan jika tidak ingin mengganti password.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>
                                    <label
                                        for="password"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Password Baru
                                    </label>

                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        autocomplete="new-password"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >

                                    @error('password')
                                        <p class="text-sm text-red-600 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label
                                        for="password_confirmation"
                                        class="block text-sm font-medium text-gray-700 mb-2"
                                    >
                                        Konfirmasi Password
                                    </label>

                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        autocomplete="new-password"
                                        class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                    >
                                </div>

                            </div>
                        </div>

                        {{-- TOMBOL --}}
                        <div class="flex justify-end pt-5 border-t border-gray-100">

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition"
                            >
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>