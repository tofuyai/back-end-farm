<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Karyawan') }}
            </h2>
            <a href="{{ route('employees.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:border-emerald-900 focus:ring ring-emerald-300 disabled:opacity-25 transition ease-in-out duration-150">
                Tambah Karyawan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($employees as $employee)
                    <div class="glass-card p-6 animate-fade-in text-center">
                        <div class="w-20 h-20 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                            {{ substr($employee->name, 0, 1) }}
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $employee->name }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $employee->email }}</p>
                        <div class="pt-4 border-t border-gray-100 flex justify-center space-x-4">
                            <a href="{{ route('employees.edit', $employee) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-900 text-sm font-medium" onclick="return confirm('Hapus karyawan ini?')">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-10 text-center text-gray-500 italic">Belum ada data karyawan.</div>
                @endforelse
            </div>
            <div class="mt-6">
                {{ $employees->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
