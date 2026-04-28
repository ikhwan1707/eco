<x-app-layout>
    <x-slot name="header">Detail Setoran</x-slot>
    <div class="py-6">
        <div class="bg-white p-6 rounded shadow">
            <p><strong>Tanggal:</strong> {{ $deposit->deposit_date->format('d/m/Y') }}</p>
            <p><strong>Jenis:</strong> {{ $deposit->wasteType->name }}</p>
            <p><strong>Berat:</strong> {{ $deposit->weight_kg }} kg</p>
            <p><strong>Poin:</strong> {{ $deposit->weight_kg * $deposit->wasteType->reward_per_kg }}</p>
            <p><strong>Status:</strong> {{ ucfirst($deposit->status) }}</p>
            <p><strong>Catatan:</strong> {{ $deposit->notes ?? '-' }}</p>
            @if($deposit->photo_url)<img src="{{ $deposit->photo_url }}" class="mt-2 max-h-40">@endif
        </div>
    </div>
</x-app-layout>