<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center px-4 py-10 bg-slate-50">

        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">

            <div class="grid grid-cols-1 md:grid-cols-2">

                {{-- ===================================================== --}}
                {{-- BAGIAN KIRI --}}
                {{-- ===================================================== --}}

                <div class="hidden md:flex relative bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-10 text-white">

                    <div class="relative z-10 flex flex-col justify-between w-full">

                        <div>

                            {{-- Logo --}}
                            <div class="inline-flex items-center justify-center bg-white rounded-2xl p-3 shadow-lg">

                                <img
                                    src="/images/logo.png"
                                    alt="IMPro Digital"
                                    class="block w-28 h-28 object-contain"
                                >

                            </div>


                            <div class="mt-10">

                                <p class="text-indigo-200 text-sm font-medium">
                                    SISTEM PRESENSI MAGANG
                                </p>

                                <h1 class="mt-3 text-4xl font-bold leading-tight">
                                    Mulai Perjalanan<br>
                                    Magang Kamu
                                </h1>

                                <p class="mt-5 text-indigo-100 leading-relaxed max-w-sm">
                                    Buat akun untuk mengakses sistem presensi,
                                    laporan kerja, dan aktivitas magang kamu.
                                </p>

                            </div>

                        </div>


                        {{-- Fitur --}}
                        <div class="mt-12 space-y-4">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                                    ✓
                                </div>

                                <div>
                                    <p class="font-semibold">
                                        Presensi Digital
                                    </p>

                                    <p class="text-sm text-indigo-200">
                                        Catat kehadiran dengan mudah
                                    </p>
                                </div>

                            </div>


                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                                    ✓
                                </div>

                                <div>
                                    <p class="font-semibold">
                                        Laporan Kerja
                                    </p>

                                    <p class="text-sm text-indigo-200">
                                        Dokumentasikan pekerjaan kamu
                                    </p>
                                </div>

                            </div>


                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                                    ✓
                                </div>

                                <div>
                                    <p class="font-semibold">
                                        Data Terorganisir
                                    </p>

                                    <p class="text-sm text-indigo-200">
                                        Semua aktivitas tersimpan rapi
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Dekorasi --}}
                    <div class="absolute -right-20 -bottom-20 w-64 h-64 rounded-full bg-white/10"></div>

                    <div class="absolute -right-10 top-20 w-32 h-32 rounded-full bg-white/5"></div>

                </div>


                {{-- ===================================================== --}}
                {{-- BAGIAN REGISTER --}}
                {{-- ===================================================== --}}

                <div class="p-7 sm:p-10 md:p-12">

                    {{-- Logo Mobile --}}
                    <div class="flex justify-center md:hidden mb-8">

                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-3">

                            <img
                                src="/images/logo.png"
                                alt="IMPro Digital"
                                class="block w-24 h-24 object-contain"
                            >

                        </div>

                    </div>


                    {{-- Header --}}
                    <div class="mb-8">

                        <p class="text-sm font-semibold text-indigo-600">
                            BUAT AKUN BARU
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-slate-800">
                            Daftar Akun
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Lengkapi data di bawah untuk membuat akun magang kamu.
                        </p>

                    </div>


                    {{-- Error --}}
                    @if ($errors->any())

                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4">

                            <div class="flex items-start gap-3">

                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center font-bold">
                                    !
                                </div>

                                <div>

                                    <p class="text-sm font-semibold text-red-800">
                                        Pendaftaran gagal
                                    </p>

                                    <p class="mt-1 text-sm text-red-600">
                                        Periksa kembali data yang kamu masukkan.
                                    </p>

                                </div>

                            </div>

                        </div>

                    @endif


                    <form
                        method="POST"
                        action="{{ route('register') }}"
                        class="space-y-5"
                    >

                        @csrf


                        {{-- Nama --}}
                        <div>

                            <x-input-label
                                for="name"
                                :value="__('Nama Lengkap')"
                                class="text-sm font-semibold text-slate-700"
                            />

                            <div class="relative mt-2">

                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                                    <svg
                                        class="w-5 h-5 text-slate-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                        />
                                    </svg>

                                </div>


                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Masukkan nama lengkap"
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50 pl-12 pr-4 py-3.5 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition"
                                >

                            </div>


                            <x-input-error
                                :messages="$errors->get('name')"
                                class="mt-2"
                            />

                        </div>


                        {{-- Email --}}
                        <div>

                            <x-input-label
                                for="email"
                                :value="__('Email')"
                                class="text-sm font-semibold text-slate-700"
                            />

                            <div class="relative mt-2">

                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                                    <svg
                                        class="w-5 h-5 text-slate-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                        />
                                    </svg>

                                </div>


                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="username"
                                    placeholder="nama@email.com"
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50 pl-12 pr-4 py-3.5 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition"
                                >

                            </div>


                            <x-input-error
                                :messages="$errors->get('email')"
                                class="mt-2"
                            />

                        </div>


                        {{-- Password --}}
                        <div>

                            <x-input-label
                                for="password"
                                :value="__('Password')"
                                class="text-sm font-semibold text-slate-700"
                            />

                            <div class="relative mt-2">

                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                                    <svg
                                        class="w-5 h-5 text-slate-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                        />
                                    </svg>

                                </div>


                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50 pl-12 pr-12 py-3.5 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition"
                                >


                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-indigo-600 transition"
                                    aria-label="Tampilkan password"
                                >

                                    <svg
                                        id="eyeOpen"
                                        class="w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                        />
                                    </svg>


                                    <svg
                                        id="eyeClosed"
                                        class="hidden w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 012.05-3.405M6.228 6.228A9.955 9.955 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 019.542 7 9.97 9.97 0 01-4.132 5.411M6.228 6.228L3 3m3.228 3.228l11.544 11.544M9.88 9.88a3 3 0 104.24 4.24"
                                        />
                                    </svg>

                                </button>

                            </div>


                            <x-input-error
                                :messages="$errors->get('password')"
                                class="mt-2"
                            />

                        </div>


                        {{-- Konfirmasi Password --}}
                        <div>

                            <x-input-label
                                for="password_confirmation"
                                :value="__('Konfirmasi Password')"
                                class="text-sm font-semibold text-slate-700"
                            />

                            <div class="relative mt-2">

                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                                    <svg
                                        class="w-5 h-5 text-slate-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-.657-.052-1.3-.152-1.925z"
                                        />
                                    </svg>

                                </div>


                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50 pl-12 pr-12 py-3.5 text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition"
                                >


                                <button
                                    type="button"
                                    id="togglePasswordConfirmation"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-indigo-600 transition"
                                    aria-label="Tampilkan password"
                                >

                                    <svg
                                        id="eyeOpenConfirmation"
                                        class="w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                        />
                                    </svg>


                                    <svg
                                        id="eyeClosedConfirmation"
                                        class="hidden w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 012.05-3.405M6.228 6.228A9.955 9.955 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-4.132 5.411M6.228 6.228L3 3m3.228 3.228l11.544 11.544M9.88 9.88a3 3 0 104.24 4.24"
                                        />
                                    </svg>

                                </button>

                            </div>


                            <x-input-error
                                :messages="$errors->get('password_confirmation')"
                                class="mt-2"
                            />

                        </div>


                        {{-- Tombol --}}
                        <button
                            type="submit"
                            class="w-full flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-0.5 transition duration-200"
                        >

                            <span>Buat Akun</span>

                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4v16m8-8H4"
                                />
                            </svg>

                        </button>

                    </form>


                    {{-- Login --}}
                    <div class="mt-8 pt-6 border-t border-slate-100 text-center">

                        <p class="text-sm text-slate-500">

                            Sudah punya akun?

                            <a
                                href="{{ route('login') }}"
                                class="font-semibold text-indigo-600 hover:text-indigo-800 transition"
                            >
                                Masuk sekarang
                            </a>

                        </p>

                    </div>


                    <p class="mt-6 text-center text-xs text-slate-400">
                        © {{ date('Y') }} IMPro Digital · Sistem Presensi Magang
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- JAVASCRIPT PASSWORD --}}
    {{-- ===================================================== --}}

    <script>

        function setupPasswordToggle(
            buttonId,
            inputId,
            openIconId,
            closedIconId
        ) {

            const button = document.getElementById(buttonId);
            const input = document.getElementById(inputId);
            const openIcon = document.getElementById(openIconId);
            const closedIcon = document.getElementById(closedIconId);

            if (!button || !input) {
                return;
            }

            button.addEventListener('click', function () {

                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';

                if (openIcon) {
                    openIcon.classList.toggle('hidden', isPassword);
                }

                if (closedIcon) {
                    closedIcon.classList.toggle('hidden', !isPassword);
                }

                button.setAttribute(
                    'aria-label',
                    isPassword
                        ? 'Sembunyikan password'
                        : 'Tampilkan password'
                );

            });

        }


        setupPasswordToggle(
            'togglePassword',
            'password',
            'eyeOpen',
            'eyeClosed'
        );


        setupPasswordToggle(
            'togglePasswordConfirmation',
            'password_confirmation',
            'eyeOpenConfirmation',
            'eyeClosedConfirmation'
        );

    </script>

</x-guest-layout>