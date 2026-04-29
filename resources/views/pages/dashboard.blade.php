<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Ringkasan Peternakan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Birds -->
                <div class="glass-card p-6 flex items-center animate-fade-in" style="animation-delay: 0.1s">
                    <div class="stat-icon bg-emerald-100 text-emerald-600 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">Total Burung Hidup</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_birds'] }}</p>
                    </div>
                </div>

                <!-- Total Cages -->
                <div class="glass-card p-6 flex items-center animate-fade-in" style="animation-delay: 0.2s">
                    <div class="stat-icon bg-indigo-100 text-indigo-600 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">Total Kandang</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_cages'] }}</p>
                    </div>
                </div>

                <!-- Pending Tasks -->
                <div class="glass-card p-6 flex items-center animate-fade-in" style="animation-delay: 0.3s">
                    <div class="stat-icon bg-amber-100 text-amber-600 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">Tugas Hari Ini</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_tasks'] }}</p>
                    </div>
                </div>

                <!-- Eggs Today -->
                <div class="glass-card p-6 flex items-center animate-fade-in border-t-4 border-rose-500" style="animation-delay: 0.4s">
                    <div class="stat-icon bg-rose-100 text-rose-600 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">Produksi Telur</p>
                        <p class="text-2xl font-bold text-rose-600">{{ $stats['total_eggs_today'] }} <span class="text-xs text-gray-400 font-normal">butir hari ini</span></p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Production Trend -->
                <div class="lg:col-span-2 glass-card p-6 animate-fade-in" style="animation-delay: 0.5s">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Tren Produksi Telur (7 Hari)</h3>
                        <span class="text-xs font-semibold px-2 py-1 bg-indigo-50 text-indigo-600 rounded">Live Data</span>
                    </div>
                    <div class="h-64">
                        <canvas id="productionChart"></canvas>
                    </div>
                </div>

                <!-- Health Distribution -->
                <div class="glass-card p-6 animate-fade-in" style="animation-delay: 0.6s">
                    <h3 class="text-lg font-bold text-gray-800 mb-6">Kondisi Kesehatan Burung</h3>
                    <div class="h-64 relative">
                        <canvas id="healthChart"></canvas>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Sehat</p>
                            <p class="text-lg font-bold text-emerald-600">{{ $stats['health_stats']['sehat'] }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Sakit</p>
                            <p class="text-lg font-bold text-amber-600">{{ $stats['health_stats']['sakit'] }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Perawatan</p>
                            <p class="text-lg font-bold text-indigo-600">{{ $stats['health_stats']['perawatan'] }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Mati</p>
                            <p class="text-lg font-bold text-rose-600">{{ $stats['health_stats']['mati'] }}</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Tasks -->
                <div class="lg:col-span-2 glass-card p-6 animate-fade-in" style="animation-delay: 0.7s">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Tugas Pending Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                                    <th class="pb-3">Tugas</th>
                                    <th class="pb-3">Kandang</th>
                                    <th class="pb-3">Waktu</th>
                                    <th class="pb-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($recentTasks as $task)
                                    <tr>
                                        <td class="py-3">
                                            <div class="flex items-center">
                                                <div class="w-2 h-2 rounded-full mr-3 {{ $task->type->value == 'pakan' ? 'bg-emerald-400' : 'bg-indigo-400' }}"></div>
                                                <span class="text-sm font-medium text-gray-900">{{ $task->title }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 text-sm text-gray-500">{{ $task->cage->name }}</td>
                                        <td class="py-3 text-sm font-bold text-gray-700">{{ $task->scheduled_datetime->format('H:i') }}</td>
                                        <td class="py-3 text-right flex items-center justify-end space-x-2">
                                            @if($task->status->value != 'selesai' && auth()->user()->role->value === 'karyawan')
                                                <form action="{{ route('tasks.done', $task) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="p-1 bg-emerald-50 text-emerald-600 rounded hover:bg-emerald-100 transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('tasks.show', $task) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">DETAIL</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-gray-400 italic">Semua tugas hari ini sudah selesai! 🎉</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="glass-card p-6 animate-fade-in bg-indigo-900 text-white" style="animation-delay: 0.8s">
                    <h3 class="text-lg font-bold mb-4 text-indigo-200">Akses Cepat</h3>
                    <div class="space-y-3">
                        @if(auth()->user()->role->value === 'admin')
                            <a href="{{ route('birds.create') }}" class="flex items-center p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all group">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </div>
                                <span class="font-semibold text-sm">Tambah Burung Baru</span>
                            </a>
                            <a href="{{ route('schedules.create') }}" class="flex items-center p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all group">
                                <div class="w-8 h-8 rounded-lg bg-amber-500 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <span class="font-semibold text-sm">Atur Jadwal Rutin</span>
                            </a>
                        @else
                            <a href="{{ route('production.create') }}" class="flex items-center p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all group">
                                <div class="w-8 h-8 rounded-lg bg-rose-500 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                </div>
                                <span class="font-semibold text-sm">Input Produksi Telur</span>
                            </a>
                            <a href="{{ route('health-reports.create') }}" class="flex items-center p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all group">
                                <div class="w-8 h-8 rounded-lg bg-amber-500 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <span class="font-semibold text-sm">Lapor Burung Sakit</span>
                            </a>
                        @endif
                        <a href="{{ route('tasks.index') }}" class="flex items-center p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all group">
                            <div class="w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            </div>
                            <span class="font-semibold text-sm">Lihat Semua Tugas</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Production Chart
        const prodCtx = document.getElementById('productionChart').getContext('2d');
        new Chart(prodCtx, {
            type: 'line',
            data: {
                labels: @json($productionChart['labels']),
                datasets: [{
                    label: 'Jumlah Telur',
                    data: @json($productionChart['data']),
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#6366f1',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Health Chart
        const healthCtx = document.getElementById('healthChart').getContext('2d');
        new Chart(healthCtx, {
            type: 'doughnut',
            data: {
                labels: ['Sehat', 'Sakit', 'Perawatan', 'Mati'],
                datasets: [{
                    data: [
                        {{ $stats['health_stats']['sehat'] }},
                        {{ $stats['health_stats']['sakit'] }},
                        {{ $stats['health_stats']['perawatan'] }},
                        {{ $stats['health_stats']['mati'] }}
                    ],
                    backgroundColor: ['#10b981', '#f59e0b', '#6366f1', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
