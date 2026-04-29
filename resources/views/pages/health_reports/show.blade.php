<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Laporan Kesehatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card overflow-hidden">
                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Burung: {{ $healthReport->bird->code }}</h3>
                            <p class="text-sm text-gray-500">Dilaporkan pada {{ $healthReport->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $healthReport->condition->value == 'mati' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ strtoupper($healthReport->condition->value) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Kandang</p>
                            <p class="text-gray-900 font-semibold">{{ $healthReport->cage->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Dilaporkan Oleh</p>
                            <p class="text-gray-900 font-semibold">{{ $healthReport->reporter->name ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 mb-6">
                        <p class="text-xs text-gray-400 uppercase font-bold mb-2">Detail Keluhan</p>
                        <p class="text-gray-700 whitespace-pre-line">{{ $healthReport->notes }}</p>
                    </div>

                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Status Penanganan</p>
                            <p class="font-bold {{ $healthReport->status->value == 'pending' ? 'text-amber-500' : 'text-emerald-500' }}">
                                {{ strtoupper($healthReport->status->value) }}
                            </p>
                        </div>
                        <a href="{{ route('health-reports.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">
                            KEMBALI KE DAFTAR
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
