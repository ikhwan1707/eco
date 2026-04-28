<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Bank Sampah') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Notifikasi -->
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                {{ session('error') }}
            </div>
            @endif

            <!-- Daftar Bank Menunggu Persetujuan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Menunggu Persetujuan</h3>
                    @if($pendingBanks->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full border">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 border">Nama Bank</th>
                                    <th class="px-4 py-2 border">Email</th>
                                    <th class="px-4 py-2 border">Alamat</th>
                                    <th class="px-4 py-2 border">Telepon</th>
                                    <th class="px-4 py-2 border">Tanggal Daftar</th>
                                    <th class="px-4 py-2 border">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingBanks as $bank)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $bank->name }}</td>
                                    <td class="px-4 py-2 border">{{ $bank->email }}</td>
                                    <td class="px-4 py-2 border">{{ $bank->address ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ $bank->phone ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ $bank->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-2 border text-center">
                                        <form action="{{ route('admin.mitra.approve', $bank->id) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            <button type="submit"
                                                class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">✅
                                                Setujui</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $pendingBanks->links() }}
                    @else
                    <p class="text-gray-500">Tidak ada bank sampah yang menunggu persetujuan.</p>
                    @endif
                </div>
            </div>

            <!-- Daftar Bank yang Sudah Disetujui -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Bank Sampah yang Sudah Disetujui</h3>
                    @if($approvedBanks->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full border">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 border">Nama Bank</th>
                                    <th class="px-4 py-2 border">Email</th>
                                    <th class="px-4 py-2 border">Alamat</th>
                                    <th class="px-4 py-2 border">Telepon</th>
                                    <th class="px-4 py-2 border">Tanggal Disetujui</th>
                                    {{-- <th class="px-4 py-2 border">Aksi</th> --}}

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($approvedBanks as $bank)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $bank->name }}</td>
                                    <td class="px-4 py-2 border">{{ $bank->email }}</td>
                                    <td class="px-4 py-2 border">{{ $bank->address ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ $bank->phone ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ $bank->updated_at->format('d/m/Y H:i') }}</td>
                                    {{-- <td class="px-4 py-2 border">
                                        <form action="{{ route('admin.mitra.destroy', $bank) }}" method="POST"
                                            class="inline-block ml-2"
                                            onsubmit="return confirm('Yakin hapus bank ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <a href="{{ route('admin.mitra.edit', $bank) }}"
                                                class="text-blue-600 hover:underline">Edit</a>
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td> --}}
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $approvedBanks->links() }}
                    @else
                    <p class="text-gray-500">Belum ada bank sampah yang disetujui.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>