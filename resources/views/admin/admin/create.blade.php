<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center gap-4">

            <a
                href="{{ route('admin.admin.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            >
                ← Kembali
            </a>

            <div>

                <h2 class="text-xl font-bold text-slate-900">
                    Tambah Admin
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Buat akun administrator baru.
                </p>

            </div>

        </div>

    </x-slot>


    <div class="py-8">

        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">


            {{-- ERROR --}}

            @if ($errors->any())

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">

                    <h3 class="font-semibold text-red-800">
                        Periksa kembali data
                    </h3>

                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <form
                action="{{ route('admin.admin.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                {{-- INFORMASI AKUN --}}

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h3 class="text-lg font-bold text-slate-900">
                        Informasi Akun
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Data yang digunakan untuk login ke sistem.
                    </p>


                    <div class="mt-6 space-y-5">


                        {{-- NAMA --}}

                        <div>

                            <label
                                for="name"
                                class="mb-2 block text-sm font-semibold text-slate-700"
                            >
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                placeholder="Masukkan nama lengkap"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-500 focus:ring-slate-500"
                            >

                        </div>


                        {{-- EMAIL --}}

                        <div>

                            <label
                                for="email"
                                class="mb-2 block text-sm font-semibold text-slate-700"
                            >
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="admin@example.com"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-500 focus:ring-slate-500"
                            >

                        </div>


                        {{-- FOTO --}}

                        <div>

                            <label
                                for="foto"
                                class="mb-2 block text-sm font-semibold text-slate-700"
                            >
                                Foto Profil
                            </label>

                            <input
                                type="file"
                                id="foto"
                                name="foto"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm"
                            >

                            <p class="mt-2 text-xs text-slate-500">
                                JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- PASSWORD --}}

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h3 class="text-lg font-bold text-slate-900">
                        Keamanan
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Tentukan password untuk akun admin.
                    </p>


                    <div class="mt-6 grid gap-5 md:grid-cols-2">


                        {{-- PASSWORD --}}

                        <div>

                            <label
                                for="password"
                                class="mb-2 block text-sm font-semibold text-slate-700"
                            >
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                placeholder="Masukkan password"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-500 focus:ring-slate-500"
                            >

                        </div>


                        {{-- KONFIRMASI --}}

                        <div>

                            <label
                                for="password_confirmation"
                                class="mb-2 block text-sm font-semibold text-slate-700"
                            >
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                placeholder="Ulangi password"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-500 focus:ring-slate-500"
                            >

                        </div>

                    </div>

                </div>


                {{-- INFORMASI ROLE --}}

                <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 p-5">

                    <p class="text-sm font-semibold text-blue-800">
                        Role Administrator
                    </p>

                    <p class="mt-1 text-sm text-blue-700">
                        Akun ini otomatis dibuat sebagai administrator.
                        Role tidak perlu dipilih secara manual.
                    </p>

                </div>


                {{-- BUTTON --}}

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('admin.admin.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Batal
                    </a>


                    <button
                        type="submit"
                        style="background-color: #0f172a; color: white;"
                        class="inline-flex items-center justify-center rounded-xl px-6 py-3 text-sm font-semibold shadow-sm hover:opacity-90"
                    >
                        ✓ Simpan Admin
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>