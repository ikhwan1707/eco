<x-app-layout>
    <x-slot name="header">Laporan Komunitas per RW</x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded shadow p-6 mb-6">
                <form method="POST" action="{{ route('admin.reports.generate') }}" class="flex flex-wrap gap-4">
                    @csrf
                    <input type="text" name="rw_name" placeholder="Nama RW (contoh: RW 05)" required
                        class="border rounded p-2">
                    <input type="date" name="period_start" required class="border rounded p-2">
                    <input type="date" name="period_end" required class="border rounded p-2">
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Generate</button>
                </form>
            </div>
            <div class="bg-white rounded shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Laporan Tersimpan</h3>
                <table class="min-w-full border">
                    <thead>
                        <tr>
                            <th>RW</th>
                            <th>Periode</th>
                            <th>Total Sampah (kg)</th>
                            <th>CO₂ (kg)</th>
                            <th>Penghematan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $report)
                        <tr>
                            <td class="p-2 border">{{ $report->rw_name }}</td>
                            <td class="p-2 border">{{ $report->period_start->format('d/m/Y') }} - {{
                                $report->period_end->format('d/m/Y') }}</td>
                            <td class="p-2 border">{{ number_format($report->total_weight,1) }}</td>
                            <td class="p-2 border">{{ number_format($report->total_co2,1) }}</td>
                            <td class="p-2 border">{{ number_format($report->total_saving) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $reports->links() }}
            </div>
        </div>
    </div>
</x-app-layout>