<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Burung Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in">
                <form action="{{ route('birds.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Code -->
                        <div>
                            <x-input-label for="code" :value="__('Kode Burung')" />
                            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code')" required autofocus />
                            <x-input-error :messages="$errors->get('code')" class="mt-2" />
                        </div>

                        <!-- Bird Type -->
                        <div>
                            <x-input-label for="bird_type_id" :value="__('Jenis Burung')" />
                            <select id="bird_type_id" name="bird_type_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Pilih Jenis</option>
                                @foreach($birdTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('bird_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('bird_type_id')" class="mt-2" />
                        </div>

                        <!-- Cage -->
                        <div>
                            <x-input-label for="cage_id" :value="__('Kandang')" />
                            <select id="cage_id" name="cage_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Pilih Kandang</option>
                                @foreach($cages as $cage)
                                    <option value="{{ $cage->id }}" {{ old('cage_id') == $cage->id ? 'selected' : '' }}>{{ $cage->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('cage_id')" class="mt-2" />
                        </div>

                        <!-- Gender -->
                        <div>
                            <x-input-label for="gender" :value="__('Gender')" />
                            <select id="gender" name="gender" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="unknown" {{ old('gender') == 'unknown' ? 'selected' : '' }}>Unknown</option>
                                <option value="jantan" {{ old('gender') == 'jantan' ? 'selected' : '' }}>Jantan</option>
                                <option value="betina" {{ old('gender') == 'betina' ? 'selected' : '' }}>Betina</option>
                            </select>
                            <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                        </div>

                        <!-- Birth Date -->
                        <div>
                            <x-input-label for="birth_date" :value="__('Tanggal Lahir')" />
                            <x-text-input id="birth_date" class="block mt-1 w-full" type="date" name="birth_date" :value="old('birth_date')" />
                            <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
                        </div>

                        <!-- Health Status -->
                        <div>
                            <x-input-label for="health_status" :value="__('Status Kesehatan')" />
                            <select id="health_status" name="health_status" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="sehat" {{ old('health_status') == 'sehat' ? 'selected' : '' }}>Sehat</option>
                                <option value="sakit" {{ old('health_status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="perawatan" {{ old('health_status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                            </select>
                            <x-input-error :messages="$errors->get('health_status')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mt-6">
                        <x-input-label for="notes" :value="__('Catatan')" />
                        <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <a href="{{ route('birds.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="btn-primary-gradient">
                            {{ __('Simpan Burung') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
