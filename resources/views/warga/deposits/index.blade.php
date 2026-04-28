<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Setoran Saya</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <a href="{{ route('warga.deposits.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+
                        Catat Baru</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-4 py-2 border">Tanggal</th>
                                <th class="px-4 py-2 border">Jenis</th>
                                <th class="px-4 py-2 border">Berat (kg)</th>
                                <th class="px-4 py-2 border">Poin</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deposits as $deposit)
                            <tr>
                                <td class="px-4 py-2 border">{{ $deposit->deposit_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 border">{{ $deposit->wasteType->name }}</td>
                                <td class="px-4 py-2 border">{{ $deposit->weight_kg }}</td>
                                <td class="px-4 py-2 border">{{ $deposit->weight_kg * $deposit->wasteType->reward_per_kg
                                    }}</td>
                                <td class="px-4 py-2 border">{{ ucfirst($deposit->status) }}</td>
                                <td class="px-4 py-2 border">
                                    <a href="{{ route('warga.deposits.show', $deposit) }}"
                                        class="text-blue-600">Detail</a>
                                    @if($deposit->status == 'pending')
                                    | <a href="{{ route('warga.deposits.edit', $deposit) }}"
                                        class="text-yellow-600">Edit</a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $deposits->links() }}
            </div>
        </div>
    </div>
</x-app-layout>