<!-- Sidebar for Desktop -->
<aside class="hidden md:flex flex-col w-64 bg-slate-900 text-slate-300 border-r border-slate-800 shrink-0">
    <!-- Brand / Title -->
    <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800">
        <span class="text-xl font-bold text-white tracking-wider flex items-center space-x-2">
            <span class="h-8 w-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white text-base font-extrabold shadow-md">S</span>
            <span>SMPS V1</span>
        </span>
    </div>

    <!-- Navigation List -->
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <!-- Home Icon -->
            <svg class="h-5 w-5 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </x-nav-link>

        <x-nav-link :href="route('santri.index')" :active="request()->routeIs('santri.*')">
            <!-- Users Icon -->
            <svg class="h-5 w-5 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Manajemen Santri
        </x-nav-link>

        <x-nav-link :href="route('session.index')" :active="request()->routeIs('session.*')">
            <!-- Calendar Icon -->
            <svg class="h-5 w-5 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Absensi Kegiatan
        </x-nav-link>

        <x-nav-link :href="route('halaqah.index')" :active="request()->routeIs('halaqah.*')">
            <!-- Book Icon -->
            <svg class="h-5 w-5 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            Halaqah & Tahfidz
        </x-nav-link>

        <x-nav-link :href="route('perizinan.index')" :active="request()->routeIs('perizinan.*')">
            <!-- Ticket Icon -->
            <svg class="h-5 w-5 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Perizinan Santri
        </x-nav-link>

        <x-nav-link :href="route('violation.index')" :active="request()->routeIs('violation.*')">
            <!-- Shield Warning Icon -->
            <svg class="h-5 w-5 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Data Pelanggaran
        </x-nav-link>

        <x-nav-link :href="route('pembinaan.index')" :active="request()->routeIs('pembinaan.*')">
            <!-- Shield Info Icon -->
            <svg class="h-5 w-5 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Bimbingan Pembinaan
        </x-nav-link>
    </nav>

    <!-- Logout Block -->
    <div class="p-4 border-t border-slate-800 bg-slate-950">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition duration-150">
                <!-- Log out Icon -->
                <svg class="h-5 w-5 mr-3 shrink-0 text-slate-500 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar Aplikasi
            </button>
        </form>
    </div>
</aside>

<!-- Bottom Navigation for Mobile -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-slate-900 border-t border-slate-800 z-40 px-2 py-1 shadow-lg">
    <div class="flex justify-around items-center">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center py-2 px-3 text-xs font-semibold rounded-xl {{ request()->routeIs('dashboard') ? 'text-emerald-500 bg-slate-800' : 'text-slate-400 hover:text-white' }}">
            <svg class="h-5 w-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Beranda</span>
        </a>

        <a href="{{ route('santri.index') }}" class="flex flex-col items-center py-2 px-3 text-xs font-semibold rounded-xl {{ request()->routeIs('santri.*') ? 'text-emerald-500 bg-slate-800' : 'text-slate-400 hover:text-white' }}">
            <svg class="h-5 w-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>Santri</span>
        </a>

        <a href="{{ route('session.index') }}" class="flex flex-col items-center py-2 px-3 text-xs font-semibold rounded-xl {{ request()->routeIs('session.*') ? 'text-emerald-500 bg-slate-800' : 'text-slate-400 hover:text-white' }}">
            <svg class="h-5 w-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span>Absen</span>
        </a>

        <a href="{{ route('halaqah.index') }}" class="flex flex-col items-center py-2 px-3 text-xs font-semibold rounded-xl {{ request()->routeIs('halaqah.*') ? 'text-emerald-500 bg-slate-800' : 'text-slate-400 hover:text-white' }}">
            <svg class="h-5 w-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <span>Halaqah</span>
        </a>

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex flex-col items-center py-2 px-3 text-xs font-semibold rounded-xl text-slate-400 hover:text-white">
                <svg class="h-5 w-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Lainnya</span>
            </button>
            <div x-show="open" @click.away="open = false" class="absolute bottom-16 right-0 w-48 bg-slate-950 border border-slate-800 rounded-xl shadow-xl py-2 z-50 animate-fade-in-up">
                <a href="{{ route('perizinan.index') }}" class="block px-4 py-3 text-sm text-slate-300 hover:bg-slate-800 hover:text-white font-medium">Perizinan</a>
                <a href="{{ route('violation.index') }}" class="block px-4 py-3 text-sm text-slate-300 hover:bg-slate-800 hover:text-white font-medium">Pelanggaran</a>
                <a href="{{ route('pembinaan.index') }}" class="block px-4 py-3 text-sm text-slate-300 hover:bg-slate-800 hover:text-white font-medium">Bimbingan</a>
                <div class="border-t border-slate-800 my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 text-sm text-rose-400 hover:bg-rose-950 hover:text-rose-300 font-medium">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
