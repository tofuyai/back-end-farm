<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Laporan Kesehatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card p-8 animate-fade-in">
                <form action="{{ route('health-reports.update', $healthReport) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="bird_id" :value="__('Pilih Burung (Kode)')" />
                            <select id="bird_id" name="bird_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($birds as $bird)
                                    <option value="{{ $bird->id }}" {{ $healthReport->bird_id == $bird->id ? 'selected' : '' }}>
                                        {{ $bird->code }} ({{ $bird->cage->name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="cage_id" :value="__('Pilih Kandang')" />
                            <select id="cage_id" name="cage_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach($cages as $cage)
                                    <option value="{{ $cage->id }}" {{ $healthReport->cage_id == $cage->id ? 'selected' : '' }}>
                                        {{ $cage->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="condition" :value="__('Kondisi')" />
                            <select id="condition" name="condition" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="sakit" {{ $healthReport->condition->value == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="cedera" {{ $healthReport->condition->value == 'cedera' ? 'selected' : '' }}>Cedera</option>
                                <option value="mati" {{ $healthReport->condition->value == 'mati' ? 'selected' : '' }}>Mati</option>
                            </select>
                        </div>

                        @if(auth()->user()->role->value === 'admin')
                        <div>
                            <x-input-label for="status" :value="__('Status Penanganan')" />
                            <select id="status" name="status" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="pending" {{ $healthReport->status->value == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="proses" {{ $healthReport->status->value == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ $healthReport->status->value == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        @endif

                        <div>
                            <x-input-label for="notes" :value="__('Detail Keluhan')" />
                            <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>{{ $healthReport->notes }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <a href="{{ route('health-reports.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button class="btn-primary-gradient">Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
