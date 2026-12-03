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
                    Edit Admin
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui informasi akun administrator.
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
                action="{{ route('admin.admin.update', $user) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                @method('PUT')


                {{-- INFORMASI AKUN --}}

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h3 class="text-lg font-bold text-slate-900">
                        Informasi Akun
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Perbarui data akun administrator.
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
                                value="{{ old('name', $user->name) }}"
                                required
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
                                value="{{ old('email', $user->email) }}"
                                required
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


                            @if ($user->foto)

                                <div class="mb-4 flex items-center gap-4">

                                    <img
                                        src="{{ asset('storage/' . $user->foto) }}"
                                        alt="{{ $user->name }}"
                                        class="h-20 w-20 rounded-2xl object-cover border border-slate-200"
                                    >

                                    <div>

                                        <p class="text-sm font-semibold text-slate-700">
                                            Foto saat ini
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Pilih foto baru jika ingin menggantinya.
                                        </p>

                                    </div>

                                </div>

                            @endif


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
                        Ganti Password
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Kosongkan jika password tidak ingin diubah.
                    </p>


                    <div class="mt-6 grid gap-5 md:grid-cols-2">


                        {{-- PASSWORD --}}

                        <div>

                            <label
                                for="password"
                                class="mb-2 block text-sm font-semibold text-slate-700"
                            >
                                Password Baru
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Kosongkan jika tidak diubah"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-500 focus:ring-slate-500"
                            >

                        </div>


                        {{-- KONFIRMASI PASSWORD --}}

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
                                placeholder="Ulangi password baru"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-slate-500 focus:ring-slate-500"
                            >

                        </div>

                    </div>

                </div>


                {{-- ROLE --}}

                <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 p-5">

                    <p class="text-sm font-semibold text-blue-800">
                        Role Administrator
                    </p>

                    <p class="mt-1 text-sm text-blue-700">
                        Akun ini tetap memiliki role Administrator.
                        Role tidak dapat diubah dari halaman ini.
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
                        ✓ Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout> 