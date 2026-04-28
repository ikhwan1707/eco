<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Bank Sampah: {{ $bank->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Kartu statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-yellow-50 p-4 rounded shadow">
                    <p class="text-sm text-gray-600">Menunggu Verifikasi</p>
                    <p class="text-2xl font-bold text-yellow-700">{{ $pendingCount }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded shadow">
                    <p class="text-sm text-gray-600">Terverifikasi</p>
                    <p class="text-2xl font-bold text-green-700">{{ $verifiedCount }}</p>
                </div>
                <div class="bg-blue-50 p-4 rounded shadow">
                    <p class="text-sm text-gray-600">Total Sampah Masuk (kg)</p>
                    <p class="text-2xl font-bold text-blue-700">{{ number_format($totalWeight, 1) }}</p>
                </div>
            </div>

            <!-- Tabel Setoran Pending -->
            <div class="bg-white rounded shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Setoran Menunggu Verifikasi</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-2 border">Warga</th>
                                <th class="p-2 border">Jenis</th>
                                <th class="p-2 border">Berat (kg)</th>
                                <th class="p-2 border">Tanggal</th>
                                <th class="p-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingDeposits as $deposit)
                            <tr>
                                <td class="p-2 border">{{ $deposit->user->name }}</td>
                                <td class="p-2 border">{{ $deposit->wasteType->name }}</td>
                                <td class="p-2 border">{{ $deposit->weight_kg }}</td>
                                <td class="p-2 border">{{ $deposit->deposit_date->format('d/m/Y') }}</td>
                                <td class="p-2 border">
                                    <form action="{{ route('mitra.verify', $deposit->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="bg-green-600 text-white px-3 py-1 rounded">Verifikasi</button>
                                    </form>
                                    <form action="{{ route('mitra.reject', $deposit->id) }}" method="POST"
                                        class="inline ml-2">
                                        @csrf
                                        <button type="submit"
                                            class="bg-red-600 text-white px-3 py-1 rounded">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Tidak ada setoran pending.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $pendingDeposits->links() }}
            </div>
        </div>
    </div>
</x-app-layout>