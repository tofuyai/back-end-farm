<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Burung') }} - {{ $bird->code }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in">
                <form action="{{ route('birds.update', $bird) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="code" :value="__('Kode Burung')" />
                            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code', $bird->code)" required />
                            <x-input-error :messages="$errors->get('code')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="bird_type_id" :value="__('Jenis Burung')" />
                            <select id="bird_type_id" name="bird_type_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($birdTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('bird_type_id', $bird->bird_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="cage_id" :value="__('Kandang')" />
                            <select id="cage_id" name="cage_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($cages as $cage)
                                    <option value="{{ $cage->id }}" {{ old('cage_id', $bird->cage_id) == $cage->id ? 'selected' : '' }}>{{ $cage->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="gender" :value="__('Gender')" />
                            <select id="gender" name="gender" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="unknown" {{ old('gender', $bird->gender) == 'unknown' ? 'selected' : '' }}>Unknown</option>
                                <option value="jantan" {{ old('gender', $bird->gender) == 'jantan' ? 'selected' : '' }}>Jantan</option>
                                <option value="betina" {{ old('gender', $bird->gender) == 'betina' ? 'selected' : '' }}>Betina</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="health_status" :value="__('Status Kesehatan')" />
                            <select id="health_status" name="health_status" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="sehat" {{ old('health_status', $bird->health_status->value) == 'sehat' ? 'selected' : '' }}>Sehat</option>
                                <option value="sakit" {{ old('health_status', $bird->health_status->value) == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="perawatan" {{ old('health_status', $bird->health_status->value) == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                                <option value="mati" {{ old('health_status', $bird->health_status->value) == 'mati' ? 'selected' : '' }}>Mati</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="birth_date" :value="__('Tanggal Lahir')" />
                            <x-text-input id="birth_date" class="block mt-1 w-full" type="date" name="birth_date" :value="old('birth_date', $bird->birth_date?->format('Y-m-d'))" />
                        </div>
                    </div>

                    <div class="mt-6">
                        <x-input-label for="notes" :value="__('Catatan')" />
                        <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('notes', $bird->notes) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <a href="{{ route('birds.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="btn-primary-gradient">Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
