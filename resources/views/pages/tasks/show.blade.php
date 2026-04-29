<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Tugas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card overflow-hidden animate-fade-in">
                <div class="p-8">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-indigo-500">{{ $task->type->value }}</span>
                            <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $task->title }}</h3>
                        </div>
                        <span class="px-3 py-1 text-sm font-bold rounded-full 
                            {{ $task->status->value == 'completed' ? 'bg-emerald-100 text-emerald-800' : ($task->status->value == 'overdue' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ strtoupper($task->status->value) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Kandang</p>
                                <p class="text-lg font-medium text-gray-900">{{ $task->cage->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Waktu Terjadwal</p>
                                <p class="text-lg font-medium text-gray-900">{{ $task->scheduled_datetime->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Diselesaikan Oleh</p>
                                <p class="text-lg font-medium text-gray-900">{{ $task->completedBy->name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Waktu Penyelesaian</p>
                                <p class="text-lg font-medium text-gray-900">{{ $task->completed_at?->format('d M Y, H:i') ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-2">Instruksi / Catatan</p>
                        <p class="text-gray-700 italic">{{ $task->notes ?? 'Tidak ada instruksi khusus.' }}</p>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('tasks.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
