<x-app-layout>
    <x-slot name="header">Kelola Jenis Sampah</x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <a href="{{ route('admin.waste-types.create') }}"
                    class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah</a>
                <table class="w-full border">
                    <thead>
                        <tr>
                            <th class="border p-2">Nama</th>
                            <th>CO₂ Factor</th>
                            <th>Reward/kg</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($wasteTypes as $wt)
                        <tr>
                            <td class="border p-2">{{ $wt->name }}</td>
                            <td class="border p-2">{{ $wt->co2_factor }}</td>
                            <td class="border p-2">{{ number_format($wt->reward_per_kg) }}</td>
                            <td class="border p-2">
                                <a href="{{ route('admin.waste-types.edit', $wt) }}" class="text-blue-600">Edit</a>
                                <form action="{{ route('admin.waste-types.destroy', $wt) }}" method="POST"
                                    class="inline" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 ml-2">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $wasteTypes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>