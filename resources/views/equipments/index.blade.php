@extends('layouts.app')

@section('title', 'Inventaris Peralatan - Smart-Hub')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-700">Inventaris Peralatan</h2>
        <a href="{{ route('equipments.create') }}" class="bg-prof-blue hover:bg-opacity-90 text-white px-4 py-2 rounded shadow text-sm font-medium transition duration-200">
            + Tambah Alat
        </a>
    </div>

    <!-- Tabel Data Bersih & Simpel -->
    <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Alat</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jadwal Peminjaman</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($equipments ?? [] as $equipment)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $equipment->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $equipment->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($equipment->description, 50) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($equipment->status === 'available')
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">Available</span>
                            @else
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800 border border-orange-200">Borrowed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">
                            <ul class="list-disc list-inside">
                                @forelse($equipment->bookings()->where('status', 'approved')->where('end_time', '>', now())->get() as $b)
                                    <li>{{ \Carbon\Carbon::parse($b->start_time)->format('d M (H:i)') }} - {{ $b->user->name ?? 'User' }}</li>
                                @empty
                                    <li class="list-none text-gray-400">Tidak ada jadwal</li>
                                @endforelse
                            </ul>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex justify-end items-center space-x-3">
                            <a href="{{ route('equipments.edit', $equipment->id) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                            <form action="{{ route('equipments.destroy', $equipment->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 text-sm">
                            Belum ada data peralatan yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
