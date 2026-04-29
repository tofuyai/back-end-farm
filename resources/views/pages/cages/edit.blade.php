<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kandang') }} - {{ $cage->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in">
                <form action="{{ route('cages.update', $cage) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="name" :value="__('Nama Kandang')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $cage->name)" required />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="capacity" :value="__('Kapasitas')" />
                                <x-text-input id="capacity" class="block mt-1 w-full" type="number" name="capacity" :value="old('capacity', $cage->capacity)" required />
                            </div>

                            <div>
                                <x-input-label for="cleanliness_status" :value="__('Status Kebersihan')" />
                                <select id="cleanliness_status" name="cleanliness_status" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="bersih" {{ old('cleanliness_status', $cage->cleanliness_status->value) == 'bersih' ? 'selected' : '' }}>Bersih</option>
                                    <option value="perlu_dibersihkan" {{ old('cleanliness_status', $cage->cleanliness_status->value) == 'perlu_dibersihkan' ? 'selected' : '' }}>Perlu Dibersihkan</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Catatan')" />
                            <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('notes', $cage->notes) }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <a href="{{ route('cages.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="btn-primary-gradient">Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
