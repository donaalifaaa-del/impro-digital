<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">

            <div>
                <h2 class="text-xl font-bold text-slate-900">
                    Kelola Admin
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Kelola akun administrator sistem.
                </p>
            </div>
        </div>
    </x-slot>


    <div class="py-8">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


            {{-- PESAN SUKSES --}}

            @if (session('success'))

                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- PESAN ERROR --}}

            @if (session('error'))

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>

            @endif


            {{-- HEADER --}}

            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="flex items-center justify-between gap-4">

                    <div>

                        <h3 class="text-lg font-bold text-slate-900">
                            Daftar Administrator
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $admin->count() }} akun admin terdaftar.
                        </p>

                    </div>


                    {{-- TOMBOL TAMBAH --}}

                    <a
                        href="{{ route('admin.admin.create') }}"
                        style="background-color: #0f172a; color: white;"
                        class="inline-flex items-center rounded-xl px-5 py-3 text-sm font-semibold shadow-sm hover:opacity-90"
                    >
                        + Tambah Admin
                    </a>

                </div>

            </div>


            {{-- DAFTAR ADMIN --}}

            @if ($admin->count() > 0)

                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">

                    @foreach ($admin as $item)

                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                            {{-- PROFILE --}}

                            <div class="flex items-center gap-4">

                                @if ($item->foto)

                                    <img
                                        src="{{ asset('storage/' . $item->foto) }}"
                                        alt="{{ $item->name }}"
                                        class="h-16 w-16 rounded-2xl object-cover"
                                    >

                                @else

                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 text-xl font-bold text-white">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>

                                @endif


                                <div class="min-w-0">

                                    <h3 class="truncate font-bold text-slate-900">
                                        {{ $item->name }}
                                    </h3>

                                    <p class="mt-1 truncate text-sm text-slate-500">
                                        {{ $item->email }}
                                    </p>

                                    <span class="mt-2 inline-block rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                        Administrator
                                    </span>

                                </div>

                            </div>


                            {{-- ACTION --}}

                            <div class="mt-6 space-y-2">

                                <a
                                    href="{{ route('admin.admin.show', $item) }}"
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50"
                                >
                                    Detail
                                </a>


                                <a
                                    href="{{ route('admin.admin.edit', $item) }}"
                                    class="block w-full rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-center text-sm font-semibold text-blue-700 hover:bg-blue-100"
                                >
                                    Edit
                                </a>


                                @if ($item->id !== auth()->id())

                                    <form
                                        action="{{ route('admin.admin.destroy', $item) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus admin ini?')"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="w-full rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                @else

                                    <div class="w-full rounded-xl bg-slate-100 px-4 py-2.5 text-center text-sm font-semibold text-slate-400">
                                        Akun Anda
                                    </div>

                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>


            @else


                {{-- EMPTY STATE --}}

                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">

                    <h3 class="text-lg font-bold text-slate-900">
                        Belum ada admin
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        Belum ada akun administrator yang terdaftar.
                    </p>

                    <a
                        href="{{ route('admin.admin.create') }}"
                        style="background-color: #0f172a; color: white;"
                        class="inline-flex items-center rounded-xl px-5 py-3 text-sm font-semibold shadow-sm hover:opacity-90"
                    >
                        + Tambah Admin
                    </a>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>