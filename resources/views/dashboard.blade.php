<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Warga') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600 mb-4">Selamat datang, <strong>{{ Auth::user()->name }}</strong> ({{
                    Auth::user()->rw_name ?? 'Warga' }})</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-green-50 p-4 rounded-lg shadow text-center">
                        <p class="text-sm text-gray-600">Total Sampah Terkelola</p>
                        <p class="text-3xl font-bold text-green-700">{{ number_format($totalWeight, 1) }} kg</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg shadow text-center">
                        <p class="text-sm text-gray-600">Pengurangan CO₂</p>
                        <p class="text-3xl font-bold text-blue-700">{{ number_format($totalCo2, 1) }} kg</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg shadow text-center">
                        <p class="text-sm text-gray-600">Poin Reward</p>
                        <p class="text-3xl font-bold text-yellow-700">{{ number_format($totalPoints) }}</p>
                    </div>
                </div>

                <div class="flex space-x-4 mb-6">
                    <a href="{{ route('warga.deposits.create') }}"
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">+ Catat Setoran
                        Manual</a>
                    <a href="{{ route('warga.ai-scan') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">🤖 AI Scan Sampah</a>
                </div>

                <h3 class="text-lg font-semibold mb-3">Riwayat Setoran Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-4 py-2 border">Tanggal</th>
                                <th class="px-4 py-2 border">Jenis</th>
                                <th class="px-4 py-2 border">Berat (kg)</th>
                                <th class="px-4 py-2 border">Poin</th>
                                <th class="px-4 py-2 border">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDeposits as $deposit)
                            <tr class="text-center">
                                <td class="px-4 py-2 border">{{ $deposit->deposit_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 border">{{ $deposit->wasteType->name }}</td>
                                <td class="px-4 py-2 border">{{ $deposit->weight_kg }}</td>
                                <td class="px-4 py-2 border">{{ $deposit->weight_kg * $deposit->wasteType->reward_per_kg
                                    }}</td>
                                <td class="px-4 py-2 border">
                                    @if($deposit->status == 'verified')
                                    <span class="text-green-600">Diverifikasi</span>
                                    @elseif($deposit->status == 'pending')
                                    <span class="text-yellow-600">Menunggu</span>
                                    @else
                                    <span class="text-red-600">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Belum ada setoran</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>