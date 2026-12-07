@php
    $role = Auth::user()->roles->first()?->name ?? '-';
    $roleLabel = [
        'admin' => 'Admin',
        'pengampu' => 'Pengampu',
        'guru' => 'Guru',
        'wali_santri' => 'Wali Santri',
    ][$role] ?? $role;
@endphp

<!-- Sidebar navigasi (Islami Hijau Emerald Sesuai Mockup) -->
<aside class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col -translate-x-full bg-gradient-to-b from-[#0d3b2e] via-[#092c22] to-[#051c15] text-white shadow-2xl transition-transform duration-200 ease-in-out sm:translate-x-0 border-r border-emerald-900/50"
       x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full sm:translate-x-0'">

    <!-- Logo dan branding pondok (Sesuai Mockup) -->
    <div class="relative flex flex-col items-center border-b border-emerald-800/40 px-5 pt-6 pb-5 text-center">
        <button type="button"
                @click="sidebarOpen = false"
                aria-label="{{ __('Tutup menu navigasi') }}"
                class="absolute right-3 top-3 inline-flex items-center justify-center rounded-lg p-1.5 text-emerald-200 hover:bg-white/10 hover:text-white focus:outline-none sm:hidden transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <a href="{{ route('dashboard') }}" class="group flex flex-col items-center">
            <!-- Lambang / Logo Pondok -->
            @if (file_exists(public_path('images/logo.png')))
                <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 shadow-lg border border-amber-400/30 p-2 mb-3 group-hover:border-amber-400/60 transition">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Hamalatul Quran" class="h-12 w-12 object-contain drop-shadow" />
                </div>
            @elseif (file_exists(public_path('images/logo.jpg')))
                <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 shadow-lg border border-amber-400/30 p-2 mb-3 group-hover:border-amber-400/60 transition">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo Hamalatul Quran" class="h-12 w-12 object-contain drop-shadow" />
                </div>
            @else
                <!-- Lambang Kubah Mihrab Emas Islami (Default) -->
                <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-[#124b3b] to-[#08291f] shadow-lg border border-amber-400/30 p-2 mb-3 group-hover:border-amber-400/60 transition">
                    <svg class="h-11 w-11 drop-shadow" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Mihrab Arch Outer -->
                        <path d="M50 10C38 20 22 30 22 54V86C22 88.2 23.8 90 26 90H74C76.2 90 78 88.2 78 86V54C78 30 62 20 50 10Z" stroke="#F1D693" stroke-width="2.5" fill="#0A3324" fill-opacity="0.8"/>
                        <!-- Inner Arch -->
                        <path d="M50 16C41 24 28 33 28 55V84C28 85.1 28.9 86 30 86H70C71.1 86 72 85.1 72 84V55C72 33 59 24 50 16Z" stroke="#E5C378" stroke-width="1.2" stroke-dasharray="2 2" stroke-opacity="0.7"/>
                        <!-- Dome -->
                        <path d="M50 26C42 34 36 43 36 53H64C64 43 58 34 50 26Z" fill="#F1D693" fill-opacity="0.95"/>
                        <!-- Crescent & Star -->
                        <path d="M50 18V26" stroke="#F1D693" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="50" cy="18" r="2.5" stroke="#F1D693" stroke-width="1.5"/>
                        <!-- Minarets -->
                        <rect x="31" y="44" width="3.5" height="26" rx="1" fill="#E5C378" fill-opacity="0.9"/>
                        <polygon points="32.75,37 30,44 35.5,44" fill="#E5C378"/>
                        <rect x="65.5" y="44" width="3.5" height="26" rx="1" fill="#E5C378" fill-opacity="0.9"/>
                        <polygon points="67.25,37 64.5,44 70,44" fill="#E5C378"/>
                        <!-- Gate Arches -->
                        <rect x="36" y="53" width="28" height="17" fill="#08281D"/>
                        <path d="M43 70V61C43 59 44.5 57.5 46.5 57.5H46.5C48.5 57.5 50 59 50 61V70" stroke="#F1D693" stroke-width="1.5"/>
                        <path d="M50 70V61C50 59 51.5 57.5 53.5 57.5H53.5C55.5 57.5 57 59 57 61V70" stroke="#F1D693" stroke-width="1.5"/>
                        <rect x="27" y="73" width="46" height="3" rx="1" fill="#F1D693"/>
                    </svg>
                </div>
            @endif
            
            <h1 class="text-xs font-semibold tracking-wide text-emerald-100 uppercase leading-snug">Pondok Pesantren</h1>
            <h2 class="text-base font-extrabold tracking-wide text-white leading-tight">Hamalatul Quran</h2>
            <p class="mt-1 text-[11px] font-medium text-emerald-300/80">Asrama Dauroh Takhtim</p>
        </a>
    </div>

    <!-- Peran pengguna badge -->
    <div class="px-4 py-3 border-b border-emerald-800/30">
        <div class="flex items-center justify-between rounded-lg bg-white/5 px-3 py-1.5 border border-white/10">
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-200/90">{{ $roleLabel }}</span>
            <span class="flex h-2 w-2 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
            </span>
        </div>
    </div>

    <!-- Daftar menu utama -->
    <nav class="flex-1 space-y-1.5 overflow-y-auto px-3.5 py-4 scrollbar-thin">
        @role('admin')
            <p class="px-3 pb-2 pt-1 text-[10px] font-bold uppercase tracking-wider text-emerald-300/60">{{ __('Menu Utama') }}</p>

            <x-nav-link :href="route('dashboard.santri')" :active="request()->routeIs('dashboard.santri')">
                <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                <span>{{ __('Dashboard') }}</span>
            </x-nav-link>

            <x-nav-link :href="route('santri.index')" :active="request()->routeIs('santri.*')">
                <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                <span>{{ __('Data Santri') }}</span>
            </x-nav-link>

            <x-nav-link :href="route('spp.cari')" :active="request()->routeIs('spp.*') && ! request()->boolean('kuitansi')">
                <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                <span>{{ __('Pembayaran SPP') }}</span>
            </x-nav-link>

            <x-nav-link :href="route('laporan.tunggakan')" :active="request()->routeIs('laporan.tunggakan*')">
                <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                <span>{{ __('Tunggakan Santri') }}</span>
            </x-nav-link>

            <x-nav-link :href="route('spp.cari', ['kuitansi' => 1])" :active="request()->boolean('kuitansi')">
                <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span>{{ __('Kwitansi Pembayaran') }}</span>
            </x-nav-link>

            <x-nav-link :href="route('infak.index')" :active="request()->routeIs('infak.*')">
                <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                <span>{{ __('Pembayaran Infaq') }}</span>
            </x-nav-link>

            <x-nav-link :href="route('rekap.otomatis')" :active="request()->routeIs('rekap.otomatis*')">
                <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                <span>{{ __('Laporan') }}</span>
            </x-nav-link>
        @else
            <p class="px-3 pb-2 pt-1 text-[10px] font-bold uppercase tracking-wider text-emerald-300/60">{{ __('Menu Utama') }}</p>

            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard', 'dashboard.guru', 'dashboard.pengampu', 'dashboard.wali')">
                <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                <span>{{ __('Dashboard Saya') }}</span>
            </x-nav-link>

            @role('pengampu')
                <p class="px-3 pt-4 text-[10px] font-bold uppercase tracking-wider text-emerald-300/60">
                    {{ __('Laporan & Monitoring') }}
                </p>
                <div class="space-y-1.5">
                    <x-nav-link :href="route('laporan.tunggakan')" :active="request()->routeIs('laporan.tunggakan')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        <span>{{ __('Laporan Tunggakan') }}</span>
                    </x-nav-link>
                    <x-nav-link :href="route('rekap.otomatis')" :active="request()->routeIs('rekap.otomatis')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        <span>{{ __('Rekap Otomatis') }}</span>
                    </x-nav-link>
                    <x-nav-link :href="route('monitoring.keaktifan')" :active="request()->routeIs('monitoring.keaktifan')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ __('Keaktifan') }}</span>
                    </x-nav-link>
                    <x-nav-link :href="route('pelanggaran.index')" :active="request()->routeIs('pelanggaran.*')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        <span>{{ __('Pelanggaran') }}</span>
                    </x-nav-link>
                </div>
            @endrole

            @role('guru')
                <p class="px-3 pt-4 text-[10px] font-bold uppercase tracking-wider text-emerald-300/60">
                    {{ __('Bimbingan') }}
                </p>
                <div class="space-y-1.5">
                    <x-nav-link :href="route('guru.santri')" :active="request()->routeIs('guru.santri')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        <span>{{ __('Data Santri') }}</span>
                    </x-nav-link>
                    <x-nav-link :href="route('setoran-hafalan.index')" :active="request()->routeIs('setoran-hafalan.*')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        <span>{{ __('Setoran Hafalan') }}</span>
                    </x-nav-link>
                    <x-nav-link :href="route('absensi.index')" :active="request()->routeIs('absensi.*')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                        <span>{{ __('Absensi') }}</span>
                    </x-nav-link>
                </div>
            @endrole

            @role('wali_santri')
                <p class="px-3 pt-4 text-[10px] font-bold uppercase tracking-wider text-emerald-300/60">
                    {{ __('Anak Saya') }}
                </p>
                <div class="space-y-1.5">
                    <x-nav-link :href="route('portal-wali.index')" :active="request()->routeIs('portal-wali.*')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        <span>{{ __('Portal Anak') }}</span>
                    </x-nav-link>
                    <x-nav-link :href="route('pelanggaran.index')" :active="request()->routeIs('pelanggaran.*')">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        <span>{{ __('Pelanggaran') }}</span>
                    </x-nav-link>
                </div>
            @endrole
        @endrole
    </nav>

    <!-- Area Bawah & Siluet Masjid Islami (Disembunyikan di layar pendek/HP agar menu lega) -->
    <div class="relative mt-auto hidden h-36 shrink-0 overflow-hidden pointer-events-none sm:block">
        <!-- Siluet Vektor Masjid -->
        <div class="absolute inset-x-0 bottom-0 flex justify-center opacity-30">
            <svg class="h-32 w-full text-black" viewBox="0 0 256 100" fill="currentColor" preserveAspectRatio="none">
                <rect x="15" y="30" width="8" height="70" />
                <polygon points="19,15 14,30 24,30" />
                <circle cx="19" cy="12" r="2" />
                
                <path d="M26,100 V65 C26,45 42,38 52,32 C62,38 78,45 78,65 V100 Z" />
                <line x1="52" y1="24" x2="52" y2="32" stroke="currentColor" stroke-width="2" />
                
                <path d="M72,100 V55 C72,30 98,18 116,10 C134,18 160,30 160,55 V100 Z" />
                <line x1="116" y1="2" x2="116" y2="10" stroke="currentColor" stroke-width="2" />
                <circle cx="116" cy="2" r="2.5" />
                
                <path d="M154,100 V68 C154,50 168,42 178,36 C188,42 202,50 202,68 V100 Z" />
                
                <rect x="215" y="22" width="9" height="78" />
                <polygon points="219.5,8 214,22 225,22" />
                <circle cx="219.5" cy="6" r="2" />
            </svg>
        </div>
    </div>
</aside>
