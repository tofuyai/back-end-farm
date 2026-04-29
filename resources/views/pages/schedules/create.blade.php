<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Jadwal Rutin Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in">
                <form action="{{ route('schedules.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Judul Jadwal')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus placeholder="Contoh: Pemberian Pakan Pagi" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Cage -->
                            <div>
                                <x-input-label for="cage_id" :value="__('Kandang')" />
                                <select id="cage_id" name="cage_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    @foreach($cages as $cage)
                                        <option value="{{ $cage->id }}" {{ old('cage_id') == $cage->id ? 'selected' : '' }}>{{ $cage->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('cage_id')" class="mt-2" />
                            </div>

                            <!-- Type -->
                            <div>
                                <x-input-label for="type" :value="__('Tipe Tugas')" />
                                <select id="type" name="type" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="pakan" {{ old('type') == 'pakan' ? 'selected' : '' }}>Pakan</option>
                                    <option value="kebersihan" {{ old('type') == 'kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                    <option value="vaksin" {{ old('type') == 'vaksin' ? 'selected' : '' }}>Vaksin</option>
                                    <option value="vitamin" {{ old('type') == 'vitamin' ? 'selected' : '' }}>Vitamin</option>
                                </select>
                                <x-input-error :messages="$errors->get('type')" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Time -->
                            <div>
                                <x-input-label for="scheduled_time" :value="__('Waktu (Format 24 Jam)')" />
                                <x-text-input id="scheduled_time" class="block mt-1 w-full" type="text" name="scheduled_time" :value="old('scheduled_time', '08:00')" required placeholder="HH:mm (Contoh: 13:00)" pattern="([01]?[0-9]|2[0-3]):[0-5][0-9]" title="Format harus HH:mm (00:00 - 23:59)" />
                                <p class="mt-1 text-xs text-gray-500">Gunakan format 24 jam. Contoh: 13:00 untuk jam 1 siang.</p>
                                <x-input-error :messages="$errors->get('scheduled_time')" class="mt-2" />
                            </div>

                            <!-- Repeat Type -->
                            <div>
                                <x-input-label for="repeat_type" :value="__('Perulangan')" />
                                <select id="repeat_type" name="repeat_type" x-data x-on:change="$dispatch('repeat-changed', $el.value)" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="daily" {{ old('repeat_type') == 'daily' ? 'selected' : '' }}>Harian</option>
                                    <option value="weekly" {{ old('repeat_type') == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                                    <option value="once" {{ old('repeat_type') == 'once' ? 'selected' : '' }}>Sekali Saja</option>
                                </select>
                                <x-input-error :messages="$errors->get('repeat_type')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Extra Fields for Weekly/Once -->
                        <div x-data="{ repeat: '{{ old('repeat_type', 'daily') }}' }" x-on:repeat-changed.window="repeat = $event.detail">
                            <div x-show="repeat === 'weekly'" class="mt-4">
                                <x-input-label for="day_of_week" :value="__('Hari')" />
                                <select id="day_of_week" name="day_of_week" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    @foreach(['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $index => $day)
                                        <option value="{{ $index }}" {{ old('day_of_week') == $index ? 'selected' : '' }}>{{ $day }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div x-show="repeat === 'once'" class="mt-4">
                                <x-input-label for="scheduled_date" :value="__('Tanggal')" />
                                <x-text-input id="scheduled_date" class="block mt-1 w-full" type="date" name="scheduled_date" :value="old('scheduled_date')" />
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <x-input-label for="notes" :value="__('Catatan Instruksi')" />
                            <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Instruksi khusus untuk karyawan..."></textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <a href="{{ route('schedules.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="btn-primary-gradient">
                            {{ __('Simpan Jadwal') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
