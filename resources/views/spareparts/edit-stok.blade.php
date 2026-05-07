<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Update Stok Sparepart') }}
            </h2>
            <a href="{{ route('spareparts.index') }}"
               class="text-sm text-gray-600 hover:text-gray-900 transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <form action="{{ route('spareparts.update', $sparepart) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Info Sparepart --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Sparepart
                        </label>
                        <input type="text" value="{{ $sparepart->name }}" readonly
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-gray-100">
                    </div>

                    {{-- Merk --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Merk
                        </label>
                        <input type="text" value="{{ $sparepart->merk }}" readonly
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-gray-100">
                    </div>

                    {{-- Harga --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Harga (Rp)
                        </label>
                        <input type="text" value="Rp {{ number_format($sparepart->price, 0, ',', '.') }}" readonly
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-gray-100">
                    </div>

                    {{-- Stok --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', $sparepart->stock) }}" min="0"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400
                                    @error('stock') border-red-500 @enderror">
                        @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-gray-800 text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition">
                            Update Stok
                        </button>
                        <a href="{{ route('spareparts.index') }}"
                           class="bg-gray-100 text-gray-700 px-5 py-2 rounded-md text-sm font-medium hover:bg-gray-200 transition">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>