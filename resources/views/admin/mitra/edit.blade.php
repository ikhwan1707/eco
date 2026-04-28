<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Bank Sampah</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('admin.mitra.update', $bank) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Nama Bank <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $bank->name) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Alamat</label>
                            <textarea name="address" rows="3"
                                class="w-full border-gray-300 rounded-md shadow-sm">{{ old('address', $bank->address) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Nomor Telepon</label>
                            <input type="text" name="contact" value="{{ old('contact', $bank->contact) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Jam Operasional</label>
                            <input type="text" name="operation_hours"
                                value="{{ old('operation_hours', $bank->operation_hours) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="flex justify-end">
                            <a href="{{ route('admin.mitra') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded mr-2">Batal</a>
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>