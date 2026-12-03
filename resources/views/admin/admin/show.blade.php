<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center gap-4">

            <a
                href="{{ route('admin.admin.index') }}"
                class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            >
                ← Kembali
            </a>

            <div>

                <h2 class="text-xl font-bold text-slate-900">
                    Detail Admin
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi akun administrator.
                </p>

            </div>

        </div>

    </x-slot>


    <div class="py-8">

        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">


            {{-- SUCCESS --}}

            @if (session('success'))

                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- ERROR --}}

            @if (session('error'))

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>

            @endif


            {{-- PROFILE CARD --}}

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="flex flex-col items-center gap-6 sm:flex-row">


                    {{-- FOTO --}}

                    <div class="shrink-0">

                        @if ($user->foto)

                            <img
                                src="{{ asset('storage/' . $user->foto) }}"
                                alt="{{ $user->name }}"
                                class="h-28 w-28 rounded-3xl border border-slate-200 object-cover"
                            >

                        @else

                            <div class="flex h-28 w-28 items-center justify-center rounded-3xl bg-slate-900 text-4xl font-bold text-white">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                        @endif

                    </div>


                    {{-- IDENTITAS --}}

                    <div class="text-center sm:text-left">

                        <h3 class="text-2xl font-bold text-slate-900">
                            {{ $user->name }}
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $user->email }}
                        </p>

                        <span class="mt-3 inline-flex rounded-full bg-slate-100 px-4 py-1.5 text-xs font-semibold text-slate-700">
                            Administrator
                        </span>

                    </div>

                </div>

            </div>


            {{-- DATA AKUN --}}

            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h3 class="text-lg font-bold text-slate-900">
                    Informasi Akun
                </h3>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">


                    {{-- NAMA --}}

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Nama Lengkap
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $user->name }}
                        </p>

                    </div>


                    {{-- EMAIL --}}

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Email
                        </p>

                        <p class="mt-1 break-all text-sm font-semibold text-slate-800">
                            {{ $user->email }}
                        </p>

                    </div>


                    {{-- ROLE --}}

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Role
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            Administrator
                        </p>

                    </div>


                    {{-- STATUS --}}

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Status Akun
                        </p>

                        <span class="mt-1 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                            Aktif
                        </span>

                    </div>


                    {{-- DIBUAT --}}

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Akun Dibuat
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $user->created_at?->format('d M Y, H:i') }}
                        </p>

                    </div>


                    {{-- DIPERBARUI --}}

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Terakhir Diperbarui
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $user->updated_at?->format('d M Y, H:i') }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- ACTION --}}

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('admin.admin.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Kembali
                </a>


                <a
                    href="{{ route('admin.admin.edit', $user) }}"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700"
                >
                    Edit Admin
                </a>


                @if ($user->id !== auth()->id())

                    <form
                        action="{{ route('admin.admin.destroy', $user) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus admin ini? Data akun akan dihapus permanen.')"
                    >

                        @csrf

                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white hover:bg-red-700 sm:w-auto"
                        >
                            Hapus Admin
                        </button>

                    </form>

                @endif

            </div>

        </div>

    </div>

</x-app-layout> 