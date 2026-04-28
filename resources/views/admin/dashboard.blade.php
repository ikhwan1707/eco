<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-gray-100 p-4 rounded shadow">Total Pengguna: {{ $totalUsers }}</div>
                <div class="bg-gray-100 p-4 rounded shadow">Total Warga: {{ $totalWarga }}</div>
                <div class="bg-gray-100 p-4 rounded shadow">Total Setoran: {{ $totalDeposits }}</div>
                <div class="bg-green-100 p-4 rounded shadow">Sampah Terkelola: {{ number_format($totalWeight,1) }} kg
                </div>
                <div class="bg-blue-100 p-4 rounded shadow">CO₂ Tersimpan: {{ number_format($totalCo2,1) }} kg</div>
                <div class="bg-yellow-100 p-4 rounded shadow">Total Reward (Rp): {{ number_format($totalSaving) }}</div>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('admin.users') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Kelola User</a>
                <a href="{{ route('admin.deposits') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Lihat Semua
                    Setoran</a>
                <a href="{{ route('admin.reports') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Laporan
                    Komunitas</a>
            </div>
        </div>
    </div>
</x-app-layout>