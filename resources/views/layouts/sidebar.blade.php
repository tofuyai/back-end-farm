<aside class="w-64 sidebar-gradient text-white min-h-screen flex-shrink-0 hidden md:flex flex-col">
    <div class="p-6">
        <div class="flex items-center">
            <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center mr-3 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </div>
            <span class="text-xl font-bold tracking-tight">Bird Farm <span class="text-emerald-400">MIS</span></span>
        </div>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="m3 12 2-2m0 0 7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11 2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6">
            Dashboard
        </x-sidebar-link>

        @if(auth()->user()->role->value === 'karyawan')
            <div class="pt-4 pb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4">Operasional</span>
            </div>

            <x-sidebar-link :href="route('tasks.index')" :active="request()->routeIs('tasks.*')" icon="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                Tugas Saya
            </x-sidebar-link>

            <x-sidebar-link :href="route('health-reports.index')" :active="request()->routeIs('health-reports.*')" icon="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                Lapor Kesehatan
            </x-sidebar-link>

            <x-sidebar-link :href="route('production.index')" :active="request()->routeIs('production.*')" icon="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z">
                Input Produksi
            </x-sidebar-link>
        @endif

        @if(auth()->user()->role->value === 'admin')
            <div class="pt-4 pb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4">Manajemen</span>
            </div>

            <x-sidebar-link :href="route('birds.index')" :active="request()->routeIs('birds.*')" icon="M12 19l9 2-9-18-9 18 9-2zm0 0v-8">
                Data Burung
            </x-sidebar-link>

            <x-sidebar-link :href="route('cages.index')" :active="request()->routeIs('cages.*')" icon="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                Data Kandang
            </x-sidebar-link>

            <x-sidebar-link :href="route('schedules.index')" :active="request()->routeIs('schedules.*')" icon="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                Jadwal Rutin
            </x-sidebar-link>

            <x-sidebar-link :href="route('tasks.index')" :active="request()->routeIs('tasks.*')" icon="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                Monitoring Tugas
            </x-sidebar-link>

            <div class="pt-4 pb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4">Laporan</span>
            </div>

            <x-sidebar-link :href="route('health-reports.index')" :active="request()->routeIs('health-reports.*')" icon="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                Kesehatan Burung
            </x-sidebar-link>

            <x-sidebar-link :href="route('production.index')" :active="request()->routeIs('production.*')" icon="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z">
                Produksi Telur
            </x-sidebar-link>

            <div class="pt-4 pb-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4">Sistem</span>
            </div>

            <x-sidebar-link :href="route('employees.index')" :active="request()->routeIs('employees.*')" icon="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                Data Karyawan
            </x-sidebar-link>
        @endif
    </nav>

    <div class="p-4 border-t border-gray-700">
        <div class="flex items-center mb-4 px-4">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-xs mr-3">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="overflow-hidden">
                <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-gray-400 uppercase">{{ auth()->user()->role->value }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center w-full px-4 py-2 text-sm font-medium text-gray-400 hover:text-white hover:bg-white/10 rounded-lg transition-all">
                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>
