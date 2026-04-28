<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catat Setoran Sampah</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('warga.deposits.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700">Jenis Sampah</label>
                        <select name="waste_type_id" class="w-full border rounded p-2" required>
                            <option value="">Pilih</option>
                            @foreach($wasteTypes as $type)
                            <option value="{{ $type->id }}" {{ old('waste_type_id')==$type->id ? 'selected' : '' }}>
                                {{ $type->name }} (reward: {{ number_format($type->reward_per_kg) }} poin/kg)
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Berat (kg)</label>
                        <input type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg') }}"
                            class="w-full border rounded p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Tanggal Setor</label>
                        <input type="date" name="deposit_date" value="{{ old('deposit_date', date('Y-m-d')) }}"
                            class="w-full border rounded p-2" required>
                    </div>
                    <!-- Jika sudah ada bank yang dipilih dari peta -->
                    @if($selectedBank)
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="font-semibold text-green-800">Bank yang dipilih:</p>
                        <p><strong>{{ $selectedBank->name }}</strong><br>
                            Alamat: {{ $selectedBank->address }}<br>
                            Kontak: {{ $selectedBank->contact }}<br>
                            Jam operasional: {{ $selectedBank->operation_hours }}</p>
                        <input type="hidden" name="bank_id" value="{{ $selectedBank->id }}">
                        <a href="{{ route('warga.map') }}" class="text-blue-600 text-sm">Ganti bank</a>
                    </div>
                    @else
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium">Pilih Bank Sampah Tujuan</label>
                        <select name="bank_id" class="w-full border rounded p-2" required>
                            <option value="">-- Pilih Bank --</option>
                            @foreach($banks as $bank)
                            <option value="{{ $bank->id }}" {{ old('bank_id')==$bank->id ? 'selected' : '' }}>
                                {{ $bank->name }} - {{ $bank->address }}
                            </option>
                            @endforeach
                        </select>
                        <p class="text-sm text-gray-500 mt-1">Atau <a href="{{ route('warga.map') }}" class="text-blue-600">pilih
                                bank dari peta</a>.</p>
                    </div>
                    @endif
                    <div class="mb-4">
                        <label class="block text-gray-700">Catatan (opsional)</label>
                        <textarea name="notes" class="w-full border rounded p-2" rows="3">{{ old('notes') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Foto URL (opsional)</label>
                        <input type="url" name="photo_url" value="{{ old('photo_url') }}"
                            class="w-full border rounded p-2">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>