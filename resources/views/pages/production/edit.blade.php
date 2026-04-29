<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Produksi Telur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in">
                <form action="{{ route('production.update', $production) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="cage_id" :value="__('Pilih Kandang')" />
                            <select id="cage_id" name="cage_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($cages as $cage)
                                    <option value="{{ $cage->id }}" {{ $production->cage_id == $cage->id ? 'selected' : '' }}>
                                        {{ $cage->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="date" :value="__('Tanggal Produksi')" />
                            <x-text-input id="date" class="block mt-1 w-full" type="date" name="date" :value="$production->date->format('Y-m-d')" required />
                        </div>

                        <div>
                            <x-input-label for="egg_count" :value="__('Jumlah Telur (Butir)')" />
                            <x-text-input id="egg_count" class="block mt-1 w-full" type="number" name="egg_count" :value="$production->egg_count" required min="0" />
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Catatan')" />
                            <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ $production->notes }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <a href="{{ route('production.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="btn-primary-gradient">Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
