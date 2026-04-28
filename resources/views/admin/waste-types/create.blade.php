<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Jenis Sampah') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.waste-types.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Nama Jenis Sampah</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="w-full border rounded p-2 @error('name') border-red-500 @enderror" required>
                            @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Faktor CO₂ (kg CO₂ per kg sampah)</label>
                            <input type="number" step="0.01" name="co2_factor" value="{{ old('co2_factor') }}"
                                class="w-full border rounded p-2 @error('co2_factor') border-red-500 @enderror"
                                required>
                            <p class="text-gray-500 text-sm">Contoh: Plastik=2.0, Kertas=1.0, Organik=0.5</p>
                            @error('co2_factor')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Reward per kg (poin)</label>
                            <input type="number" step="1" name="reward_per_kg" value="{{ old('reward_per_kg') }}"
                                class="w-full border rounded p-2 @error('reward_per_kg') border-red-500 @enderror"
                                required>
                            <p class="text-gray-500 text-sm">Jumlah poin yang didapat warga per kilogram sampah ini.</p>
                            @error('reward_per_kg')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : ''
                                    }} class="mr-2">
                                <span class="text-gray-700">Aktif (ditampilkan di form warga)</span>
                            </label>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>