<x-app-layout>
    <x-slot name="header">Edit Setoran</x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto">
            <form method="POST" action="{{ route('warga.deposits.update', $deposit) }}">
                @csrf @method('PUT')
                <div class="mb-4"><label>Jenis</label><select name="waste_type_id"
                        class="w-full border p-2">@foreach($wasteTypes as $t)<option value="{{ $t->id }}" @if($deposit->
                            waste_type_id==$t->id) selected @endif>{{ $t->name }}</option>@endforeach</select></div>
                <div><label>Berat</label><input type="number" step="0.1" name="weight_kg"
                        value="{{ $deposit->weight_kg }}" class="w-full border p-2" required></div>
                <div><label>Tanggal</label><input type="date" name="deposit_date"
                        value="{{ $deposit->deposit_date->format('Y-m-d') }}" class="w-full border p-2" required></div>
                <div><label>Catatan</label><textarea name="notes"
                        class="w-full border p-2">{{ $deposit->notes }}</textarea></div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded mt-4">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>