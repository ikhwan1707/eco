<x-app-layout>
    <x-slot name="header">Detail Setoran #{{ $deposit->id }}</x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white p-6 rounded shadow">
                <p><strong>Warga:</strong> {{ $deposit->user->name }}</p>
                <p><strong>RW:</strong> {{ $deposit->user->rw_name ?? '-' }}</p>
                <p><strong>Jenis:</strong> {{ $deposit->wasteType->name }}</p>
                <p><strong>Berat:</strong> {{ $deposit->weight_kg }} kg</p>
                <p><strong>CO₂:</strong> {{ number_format($deposit->co2_saved ?? ($deposit->weight_kg *
                    $deposit->wasteType->co2_factor), 2) }} kg</p>
                <p><strong>Poin:</strong> {{ number_format($deposit->points ?? ($deposit->weight_kg *
                    $deposit->wasteType->reward_per_kg)) }}</p>
                <p><strong>Status:</strong> {{ $deposit->status }}</p>
                <p><strong>Tanggal:</strong> {{ $deposit->deposit_date->format('d/m/Y') }}</p>
                <p><strong>Catatan:</strong> {{ $deposit->notes ?? '-' }}</p>
                @if($deposit->photo_url) <img src="{{ $deposit->photo_url }}" class="mt-2 max-h-40"> @endif
                <div class="mt-4">
                    <a href="{{ route('admin.deposits') }}" class="bg-gray-600 text-white px-4 py-2 rounded">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>