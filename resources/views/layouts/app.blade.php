<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased overflow-x-hidden">
        <div x-data="{ sidebarOpen: false }"
             @keydown.escape.window="sidebarOpen = false"
             class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Overlay untuk sidebar saat layar kecil -->
            <div x-show="sidebarOpen"
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-40 bg-gray-900 bg-opacity-50 sm:hidden"
                 x-cloak></div>

            <div class="min-h-screen min-w-0 flex flex-col sm:ms-64">
                @php
                    $modulAktif = collect(config('navigasi.modul'))->first(
                        fn (array $modul) => request()->routeIs($modul['rute'])
                    );
                @endphp

                <!-- Konteks halaman: judul di kiri, peran/profil di kanan -->
                @isset($header)
                    <header class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-30">
                        <div class="w-full py-3.5 px-4 sm:px-8 lg:px-10 flex items-center justify-between gap-2 sm:gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <button type="button"
                                        @click="sidebarOpen = true"
                                        aria-label="{{ __('Buka menu navigasi') }}"
                                        class="inline-flex shrink-0 items-center justify-center p-2 rounded-lg text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 focus:outline-none sm:hidden transition">
                                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                </button>
                                <div class="min-w-0">
                                    {{ $header }}
                                </div>
                            </div>

                            <div class="flex items-center gap-4 shrink-0">
                                @if (auth()->user()->hasRole('admin'))
                                    <form method="GET" action="{{ route('santri.index') }}" class="hidden w-72 shrink-0 md:block"
                                          role="search">
                                        <label class="sr-only" for="cari-global">{{ __('Cari data') }}</label>
                                        <div class="relative flex items-center">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                                <svg class="h-4 w-4 text-gray-400"
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.15 10.15Z" />
                                                </svg>
                                            </div>
                                            <input id="cari-global" name="q" type="search"
                                                   value="{{ request()->routeIs('santri.*') ? request('q') : '' }}"
                                                   placeholder="{{ __('Cari nama santri, NIS, atau kelas...') }}"
                                                   class="block w-full rounded-full border border-gray-200 bg-gray-50/50 py-2 pl-10 pr-4 text-xs text-gray-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500 placeholder:text-gray-400" />
                                        </div>
                                    </form>
                                @elseif (auth()->user()->hasRole('guru'))
                                    <form method="GET" action="{{ route('guru.santri') }}" class="hidden w-72 shrink-0 md:block"
                                          role="search">
                                        <label class="sr-only" for="cari-global">{{ __('Cari data') }}</label>
                                        <div class="relative flex items-center">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                                <svg class="h-4 w-4 text-gray-400"
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.15 10.15Z" />
                                                </svg>
                                            </div>
                                            <input id="cari-global" name="q" type="search"
                                                   value="{{ request()->routeIs('guru.santri*') ? request('q') : '' }}"
                                                   placeholder="{{ __('Cari nama santri, NIS, atau kelas...') }}"
                                                   class="block w-full rounded-full border border-gray-200 bg-gray-50/50 py-2 pl-10 pr-4 text-xs text-gray-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500 placeholder:text-gray-400" />
                                        </div>
                                    </form>
                                @elseif (auth()->user()->hasRole('pengampu'))
                                    <form method="GET" action="{{ route('monitoring.keaktifan') }}" class="hidden w-72 shrink-0 md:block"
                                          role="search">
                                        <label class="sr-only" for="cari-global">{{ __('Cari data') }}</label>
                                        <div class="relative flex items-center">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                                <svg class="h-4 w-4 text-gray-400"
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.15 10.15Z" />
                                                </svg>
                                            </div>
                                            <input id="cari-global" name="q" type="search"
                                                   value="{{ request()->routeIs('monitoring.keaktifan*') ? request('q') : '' }}"
                                                   placeholder="{{ __('Cari nama santri, NIS, atau kelas...') }}"
                                                   class="block w-full rounded-full border border-gray-200 bg-gray-50/50 py-2 pl-10 pr-4 text-xs text-gray-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-emerald-500 placeholder:text-gray-400" />
                                        </div>
                                    </form>
                                @endif

                                <!-- Profil Pengguna Dropdown (Sama Persis Tampilan Role Admin) -->
                                @php
                                    $roleRaw = auth()->user()->roles->first()?->name ?? '';
                                    $roleBadge = [
                                        'admin' => 'Admin',
                                        'pengampu' => 'Pengampu',
                                        'guru' => 'Guru',
                                        'wali_santri' => 'Wali Santri',
                                    ][$roleRaw] ?? ucfirst($roleRaw ?: 'User');
                                @endphp
                                <div class="pl-2 border-l border-gray-100">
                                    <x-dropdown align="right" width="48">
                                        <x-slot name="trigger">
                                            <button type="button" class="flex items-center gap-2.5 rounded-xl p-1.5 hover:bg-gray-50 focus:outline-none transition group cursor-pointer">
                                                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs shadow-sm group-hover:bg-emerald-200 transition">
                                                    {{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 2)) }}
                                                </div>
                                                <div class="hidden text-left sm:block">
                                                    <div class="flex items-center gap-1">
                                                        <p class="text-xs font-bold text-gray-900 leading-tight group-hover:text-emerald-700 transition">{{ auth()->user()->nama }}</p>
                                                        <svg class="h-3 w-3 text-gray-400 group-hover:text-gray-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                        </svg>
                                                    </div>
                                                    <p class="text-[10px] text-gray-400">{{ $roleBadge }}</p>
                                                </div>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <div class="px-4 py-2 border-b border-gray-100 sm:hidden">
                                                <p class="text-xs font-bold text-gray-900">{{ auth()->user()->nama }}</p>
                                                <p class="text-[10px] text-gray-500">{{ $roleBadge }}</p>
                                            </div>

                                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2 text-xs">
                                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                <span>{{ __('Ubah Profil') }}</span>
                                            </x-dropdown-link>

                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <x-dropdown-link :href="route('logout')"
                                                        class="flex items-center gap-2 text-xs text-rose-600 hover:text-rose-700 hover:bg-rose-50"
                                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                                    <svg class="h-4 w-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                    </svg>
                                                    <span>{{ __('Keluar (Log Out)') }}</span>
                                                </x-dropdown-link>
                                            </form>
                                        </x-slot>
                                    </x-dropdown>
                                </div>
                            </div>
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
