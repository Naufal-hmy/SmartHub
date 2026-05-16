@extends('layouts.app')

@section('title', 'Jadwal Peminjaman - Smart-Hub')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-700">Jadwal Peminjaman</h2>
        <a href="{{ route('bookings.create') }}" class="bg-prof-blue hover:bg-opacity-90 text-white px-4 py-2 rounded shadow text-sm font-medium transition duration-200">
            + Tambah Peminjaman
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Peminjam</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Alat</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Waktu Mulai</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Waktu Selesai</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status Approval</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status Real-time</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($bookings as $booking)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $booking->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $booking->user->name ?? 'User ID: '.$booking->user_id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $booking->equipment->name ?? 'Equipment ID: '.$booking->equipment_id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $booking->start_time->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $booking->end_time->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($booking->status === 'pending')
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">PENDING</span>
                            @elseif($booking->status === 'approved')
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 border border-green-200">APPROVED</span>
                            @else
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 border border-red-200">REJECTED</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-1">
                            @if($booking->checked_in_at)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">Checked-In</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">Waiting</span>
                            @endif

                            @if($booking->checked_out_at)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 border border-blue-200">Returned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex justify-end items-center space-x-3">
                            @if(auth()->user()->role === 'admin')
                                @if($booking->status === 'pending')
                                    <form action="{{ route('bookings.approve', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 font-bold">Approve</button>
                                    </form>
                                    <form action="{{ route('bookings.reject', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-orange-600 hover:text-orange-900 font-bold">Reject</button>
                                    </form>
                                @endif
                                
                                <a href="{{ route('bookings.edit', $booking->id) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            @else
                                <span class="text-gray-400 italic text-xs">Read-Only</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500 text-sm">
                            Belum ada data peminjaman yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
