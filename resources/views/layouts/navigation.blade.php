<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <!-- LEFT SIDE -->
            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">

                    <a
                        href="{{ Auth::user()->peran === 'admin'
                            ? route('admin.dashboard')
                            : route('dashboard') }}"
                        class="flex items-center"
                    >

                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="IMPRO DIGITAL"
                            class="block h-12 w-auto object-contain"
                        >

                    </a>

                </div>


                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    {{-- ========================= --}}
                    {{-- ADMIN NAVIGATION --}}
                    {{-- ========================= --}}

                    @if (auth()->user()->peran === 'admin')

                        <!-- Dashboard -->
                        <x-nav-link
                            :href="route('admin.dashboard')"
                            :active="request()->routeIs('admin.dashboard')"
                        >
                            Dashboard
                        </x-nav-link>


                        <!-- Data Intern -->
                        <x-nav-link
                            :href="route('admin.intern.index')"
                            :active="request()->routeIs('admin.intern.*')"
                        >
                            Data Intern
                        </x-nav-link>


                        <!-- Presensi -->
                        <x-nav-link
                            :href="route('admin.absensi.index')"
                            :active="request()->routeIs('admin.absensi.*')"
                        >
                            Presensi
                        </x-nav-link>

                        {{-- Jadwal --}}
                        <x-nav-link
                            :href="route('admin.jadwal.index')"
                            :active="request()->routeIs('admin.jadwal.*')"
                        >
                            Jadwal
                        </x-nav-link>
                        
                        {{-- Jadwal Intern --}}
                        <x-nav-link
                            :href="route('admin.jadwal-intern.index')"
                            :active="request()->routeIs('admin.jadwal-intern.*')"
                        >
                            Jadwal Intern
                        </x-nav-link>

                        <!-- Rekap -->
                         <x-nav-link
                            :href="route('admin.rekap.index')"
                            :active="request()->routeIs('admin.rekap.*')"
                            >
                            Rekap
                        </x-nav-link>


                    {{-- ========================= --}}
                    {{-- INTERN NAVIGATION --}}
                    {{-- ========================= --}}

                    @else

                        <!-- Dashboard -->
                        <x-nav-link
                            :href="route('dashboard')"
                            :active="request()->routeIs('dashboard')"
                        >
                            Dashboard
                        </x-nav-link>


                        <!-- Presensi -->
                        <x-nav-link
                            :href="route('absensi.index')"
                            :active="request()->routeIs('absensi.*')"
                        >
                            Presensi
                        </x-nav-link>


                        <!-- Laporan Kerja -->
                        <x-nav-link
                            :href="route('laporan.index')"
                            :active="request()->routeIs('laporan.*')"
                        >
                            Laporan Kerja
                        </x-nav-link>

                    @endif

                </div>

            </div>


            <!-- RIGHT SIDE / PROFILE -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button
                            class="inline-flex items-center gap-3 px-3 py-2 border border-transparent text-sm font-medium rounded-xl text-gray-600 bg-white hover:bg-gray-50 hover:text-gray-800 focus:outline-none transition"
                        >

                            <!-- Foto Profile -->
                            @if (Auth::user()->foto)

                                <img
                                    src="{{ asset('storage/' . Auth::user()->foto) }}"
                                    alt="Foto profile"
                                    class="w-9 h-9 rounded-full object-cover border border-gray-200"
                                >

                            @else

                                <div
                                    class="w-9 h-9 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-sm"
                                >
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>

                            @endif


                            <!-- Nama dan Role -->
                            <div class="text-left">

                                <div class="font-semibold text-gray-800 leading-tight">
                                    {{ Auth::user()->name }}
                                </div>

                                <div class="text-xs text-gray-400 leading-tight mt-0.5">
                                    {{ ucfirst(Auth::user()->peran) }}
                                </div>

                            </div>


                            <!-- Arrow -->
                            <div class="ms-1">

                                <svg
                                    class="fill-current h-4 w-4 text-gray-400"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20"
                                >

                                    <path
                                        fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414 1.414-1.414 0z"
                                        clip-rule="evenodd"
                                    />

                                </svg>

                            </div>

                        </button>

                    </x-slot>


                    <!-- Dropdown Content -->
                    <x-slot name="content">

                        {{-- Profile --}}
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>


                        {{-- Kelola Admin --}}

                        @if (Auth::user()->peran === 'admin')

                            <x-dropdown-link :href="route('admin.admin.index')">
                                Kelola Admin
                            </x-dropdown-link>

                        @endif


                        {{-- Logout --}}

                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                Log Out
                            </x-dropdown-link>
                        </form>
                        
                    </x-slot>

                </x-dropdown>

            </div>


            <!-- Hamburger Mobile -->
            <div class="-me-2 flex items-center sm:hidden">

                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition"
                >

                    <svg
                        class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24"
                    >

                        <!-- Hamburger -->
                        <path
                            :class="{
                                'hidden': open,
                                'inline-flex': ! open
                            }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <!-- Close -->
                        <path
                            :class="{
                                'hidden': ! open,
                                'inline-flex': open
                            }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>

                </button>

            </div>

        </div>

    </div>


    <!-- Responsive Navigation Menu -->
    <div
        :class="{
            'block': open,
            'hidden': ! open
        }"
        class="hidden sm:hidden"
    >

        <!-- Mobile Navigation Links -->
        <div class="pt-2 pb-3 space-y-1">

            {{-- ========================= --}}
            {{-- ADMIN MOBILE --}}
            {{-- ========================= --}}

            @if (Auth::user()->peran === 'admin')

                <!-- Dashboard -->
                <x-responsive-nav-link
                    :href="route('admin.dashboard')"
                    :active="request()->routeIs('admin.dashboard')"
                >
                    Dashboard
                </x-responsive-nav-link>


                <!-- Data Intern -->
                <x-responsive-nav-link
                    :href="route('admin.intern.index')"
                    :active="request()->routeIs('admin.intern.*')"
                >
                    Data Intern
                </x-responsive-nav-link>


                <!-- Presensi -->
                <x-responsive-nav-link
                    :href="route('admin.absensi.index')"
                    :active="request()->routeIs('admin.absensi.*')"
                >
                    Presensi
                </x-responsive-nav-link>

                {{-- Jadwal --}}
                <x-responsive-nav-link
                    :href="route('admin.jadwal.index')"
                    :active="request()->routeIs('admin.jadwal.*')"
                >
                    Jadwal
                </x-responsive-nav-link>

                {{-- Jadwal Intern --}}
                <x-responsive-nav-link
                    :href="route('admin.jadwal-intern.index')"
                    :active="request()->routeIs('admin.jadwal-intern.*')"
                >
                    Jadwal Intern
                </x-responsive-nav-link>

                <!-- Rekap --> 
                <x-responsive-nav-link
                    :href="route('admin.rekap.index')"
                    :active="request()->routeIs('admin.rekap.*')"
                >
                    Rekap
                </x-responsive-nav-link>

            {{-- ========================= --}}
            {{-- INTERN MOBILE --}}
            {{-- ========================= --}}

            @else

                <!-- Dashboard -->
                <x-responsive-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')"
                >
                    Dashboard
                </x-responsive-nav-link>


                <!-- Presensi -->
                <x-responsive-nav-link
                    :href="route('absensi.index')"
                    :active="request()->routeIs('absensi.*')"
                >
                    Presensi
                </x-responsive-nav-link>


                <!-- Laporan Kerja -->
                <x-responsive-nav-link
                    :href="route('laporan.index')"
                    :active="request()->routeIs('laporan.*')"
                >
                    Laporan Kerja
                </x-responsive-nav-link>

            @endif

        </div>


        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">

            <!-- User Info -->
            <div class="px-4 flex items-center gap-3">

                <!-- Foto Profile -->
                @if (Auth::user()->foto)

                    <img
                        src="{{ asset('storage/' . Auth::user()->foto) }}"
                        alt="Foto profile"
                        class="w-12 h-12 rounded-full object-cover border border-gray-200"
                    >

                @else

                    <div
                        class="w-12 h-12 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold"
                    >
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                @endif


                <!-- User Information -->
                <div class="min-w-0">

                    <div class="font-semibold text-base text-gray-800 truncate">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="font-medium text-sm text-gray-500 truncate">
                        {{ Auth::user()->email }}
                    </div>

                    <div class="text-xs text-gray-400 mt-0.5">
                        {{ ucfirst(Auth::user()->peran) }}
                    </div>

                </div>

            </div>


            <!-- Mobile Profile Menu -->
            <div class="mt-3 space-y-1">

                <!-- Profile -->
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>


                @if (Auth::user()->peran === 'admin')

                    <x-responsive-nav-link :href="route('admin.admin.index')">
                        Kelola Admin
                    </x-responsive-nav-link>

                @endif


                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >

                    @csrf

                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Log Out
                    </x-responsive-nav-link>

                </form>

            </div>

        </div>

    </div>

</nav>