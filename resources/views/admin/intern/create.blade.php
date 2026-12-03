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
                    Tambah Intern
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Tambahkan peserta magang baru ke sistem.
                </p>
            </div>

        </div>

    </x-slot>


    <div class="py-8 bg-gray-50 min-h-[calc(100vh-65px)]">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($errors->any())

                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4">

                    <p class="font-semibold mb-2">
                        Ada data yang perlu diperbaiki:
                    </p>

                    <ul class="list-disc list-inside text-sm space-y-1">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            <form
                method="POST"
                action="{{ route('admin.intern.store') }}"
                enctype="multipart/form-data"
                class="space-y-6"
            >

                @csrf


                {{-- Akun --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">

                        <h3 class="font-semibold text-gray-900">
                            Informasi Akun
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Data yang digunakan intern untuk login.
                        </p>

                    </div>


                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Nama --}}
                        <div class="md:col-span-2">

                            <label
                                for="name"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Nama Lengkap
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="Masukkan nama lengkap"
                            >

                        </div>


                        {{-- Email --}}
                        <div>

                            <label
                                for="email"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Email
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="contoh@email.com"
                            >

                        </div>


                        {{-- Password --}}
                        <div>

                            <label
                                for="password"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="Password login"
                            >

                        </div>


                        {{-- Konfirmasi --}}
                        <div>

                            <label
                                for="password_confirmation"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Konfirmasi Password
                            </label>

                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="Ulangi password"
                            >

                        </div>

                    </div>

                </div>


                {{-- Profil --}}
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">

                        <h3 class="font-semibold text-gray-900">
                            Data Profil
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Informasi pribadi peserta magang.
                        </p>

                    </div>


                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Foto --}}
                        <div class="md:col-span-2">

                            <label
                                for="foto"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Foto Profil
                            </label>

                            <input
                                id="foto"
                                type="file"
                                name="foto"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-xl file:border-0
                                file:text-sm file:font-semibold
                                file:bg-gray-900 file:text-white
                                hover:file:bg-gray-800"
                            >

                            <p class="text-xs text-gray-400 mt-2">
                                JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                            </p>

                        </div>


                        {{-- Sekolah --}}
                        <div>

                            <label
                                for="asal_sekolah"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Asal Sekolah / Kampus
                            </label>

                            <input
                                id="asal_sekolah"
                                type="text"
                                name="asal_sekolah"
                                value="{{ old('asal_sekolah') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="Contoh: Universitas Brawijaya"
                            >

                        </div>


                        {{-- Jurusan --}}
                        <div>

                            <label
                                for="jurusan"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Jurusan
                            </label>

                            <input
                                id="jurusan"
                                type="text"
                                name="jurusan"
                                value="{{ old('jurusan') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="Contoh: Teknik Informatika"
                            >

                        </div>


                        {{-- NIS/NIM --}}
                        <div>

                            <label
                                for="nis_nim"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                NIS / NIM
                            </label>

                            <input
                                id="nis_nim"
                                type="text"
                                name="nis_nim"
                                value="{{ old('nis_nim') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="Nomor identitas"
                            >

                        </div>


                        {{-- No HP --}}
                        <div>

                            <label
                                for="no_hp"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                No. HP
                            </label>

                            <input
                                id="no_hp"
                                type="text"
                                name="no_hp"
                                value="{{ old('no_hp') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="08xxxxxxxxxx"
                            >

                        </div>


                        {{-- Tanggal lahir --}}
                        <div>

                            <label
                                for="tanggal_lahir"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Tanggal Lahir
                            </label>

                            <input
                                id="tanggal_lahir"
                                type="date"
                                name="tanggal_lahir"
                                value="{{ old('tanggal_lahir') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                        </div>


                        {{-- Alamat --}}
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
                                placeholder="Masukkan alamat lengkap"
                            >{{ old('alamat') }}</textarea>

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
                            Tentukan periode pelaksanaan magang.
                        </p>

                    </div>


                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Mulai --}}
                        <div>

                            <label
                                for="mulai_magang"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Mulai Magang
                            </label>

                            <input
                                id="mulai_magang"
                                type="date"
                                name="mulai_magang"
                                value="{{ old('mulai_magang') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                        </div>


                        {{-- Selesai --}}
                        <div>

                            <label
                                for="selesai_magang"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Selesai Magang
                            </label>

                            <input
                                id="selesai_magang"
                                type="date"
                                name="selesai_magang"
                                value="{{ old('selesai_magang') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                            >

                        </div>

                    </div>

                </div>


                {{-- Tombol --}}
                <div class="flex items-center justify-end gap-3">

                    <a
                        href="{{ route('admin.intern.index') }}"
                        class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50 transition"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2.5 bg-gray-900 text-white text-sm font-semibold rounded-xl hover:bg-gray-800 transition"
                    >
                        Simpan Intern
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>