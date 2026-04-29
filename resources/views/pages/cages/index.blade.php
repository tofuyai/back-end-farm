<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Kandang') }}
            </h2>
            <a href="{{ route('cages.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:border-emerald-900 focus:ring ring-emerald-300 disabled:opacity-25 transition ease-in-out duration-150">
                Tambah Kandang
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($cages as $cage)
                    <div class="glass-card p-6 animate-fade-in hover:shadow-xl transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold text-gray-900">{{ $cage->name }}</h3>
                            <span class="px-2 py-1 text-xs font-bold rounded {{ $cage->cleanliness_status->value == 'bersih' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ strtoupper($cage->cleanliness_status->value) }}
                            </span>
                        </div>
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Kapasitas:</span>
                                <span class="font-semibold text-gray-900">{{ $cage->capacity }} Burung</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Terisi:</span>
                                <span class="font-semibold text-gray-900">{{ $cage->birds_count ?? 0 }} Burung</span>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('cages.edit', $cage) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>
                            <form action="{{ route('cages.destroy', $cage) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-900 text-sm font-medium" onclick="return confirm('Hapus kandang ini?')">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-10 text-center text-gray-500 italic">Belum ada data kandang.</div>
                @endforelse
            </div>
            <div class="mt-6">
                {{ $cages->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
