<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Semua Setoran Sampah') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Filter (opsional) -->
                    <form method="GET" action="{{ route('admin.deposits') }}" class="mb-4 flex flex-wrap gap-4">
                        <input type="text" name="search" placeholder="Cari warga / jenis"
                            value="{{ request('search') }}" class="border rounded px-3 py-1">
                        <select name="status" class="border rounded px-3 py-1">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="verified" {{ request('status')=='verified' ? 'selected' : '' }}>Terverifikasi
                            </option>
                            <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Ditolak
                            </option>
                        </select>
                        <button type="submit" class="bg-gray-600 text-white px-4 py-1 rounded">Filter</button>
                        <a href="{{ route('admin.deposits') }}" class="bg-gray-300 px-4 py-1 rounded">Reset</a>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Warga</th>
                                    <th class="px-4 py-2 border">RW</th>
                                    <th class="px-4 py-2 border">Jenis</th>
                                    <th class="px-4 py-2 border">Berat (kg)</th>
                                    <th class="px-4 py-2 border">CO₂ (kg)</th>
                                    <th class="px-4 py-2 border">Poin</th>
                                    <th class="px-4 py-2 border">Tanggal Setor</th>
                                    <th class="px-4 py-2 border">Status</th>
                                    <th class="px-4 py-2 border">AI Scan</th>
                                    <th class="px-4 py-2 border">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deposits as $deposit)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 border">{{ $deposit->id }}</td>
                                    <td class="px-4 py-2 border">{{ $deposit->user->name ?? 'Tidak diketahui' }}</td>
                                    <td class="px-4 py-2 border">{{ $deposit->user->rw_name ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ $deposit->wasteType->name ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ number_format($deposit->weight_kg, 2) }}</td>
                                    <td class="px-4 py-2 border">{{ number_format($deposit->co2_saved ??
                                        ($deposit->weight_kg * ($deposit->wasteType->co2_factor ?? 0)), 2) }}</td>
                                    <td class="px-4 py-2 border">{{ number_format($deposit->points ??
                                        ($deposit->weight_kg * ($deposit->wasteType->reward_per_kg ?? 0))) }}</td>
                                    <td class="px-4 py-2 border">{{
                                        \Carbon\Carbon::parse($deposit->deposit_date)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 border">
                                        @if($deposit->status == 'verified')
                                        <span
                                            class="text-green-600 bg-green-100 px-2 py-1 rounded-full text-xs">Terverifikasi</span>
                                        @elseif($deposit->status == 'pending')
                                        <span
                                            class="text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full text-xs">Pending</span>
                                        @else
                                        <span
                                            class="text-red-600 bg-red-100 px-2 py-1 rounded-full text-xs">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        @if($deposit->ai_scanned)
                                        <span class="text-blue-600">✅ Ya</span>
                                        @else
                                        <span class="text-gray-400">❌ Tidak</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border">
                                        <a href="{{ route('admin.deposits.show', $deposit) }}"
                                            class="text-blue-600 hover:underline">Detail</a>
                                        <form action="{{ route('admin.deposits.destroy', $deposit) }}" method="POST"
                                            class="inline-block ml-2" onsubmit="return confirm('Hapus setoran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center py-6 text-gray-500">Belum ada data setoran.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $deposits->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>