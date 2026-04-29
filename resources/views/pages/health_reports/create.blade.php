<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lapor Kondisi Burung') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in">
                <form action="{{ route('health-reports.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="bird_id" :value="__('Pilih Burung (Kode)')" />
                            <select id="bird_id" name="bird_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($birds as $bird)
                                    <option value="{{ $bird->id }}">{{ $bird->code }} ({{ $bird->cage->name }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="cage_id" :value="__('Pilih Kandang')" />
                            <select id="cage_id" name="cage_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($cages as $cage)
                                    <option value="{{ $cage->id }}">{{ $cage->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="condition" :value="__('Kondisi')" />
                            <select id="condition" name="condition" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="sakit">Sakit</option>
                                <option value="cedera">Cedera</option>
                                <option value="mati">Mati</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Detail Keluhan')" />
                            <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required placeholder="Jelaskan gejala atau kondisi burung..."></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="bg-rose-600 hover:bg-rose-700">Kirim Laporan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
