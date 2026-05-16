<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablet Check-in - Smart-Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-prof-blue { background-color: #2c3e50; }
    </style>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col">

    <!-- Header Tablet -->
    <header class="bg-prof-blue p-6 text-white shadow-lg flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold tracking-widest">SMART-HUB TABLET</h1>
            <p class="text-sm opacity-80">Selamat datang, {{ auth()->user()->name }}</p>
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('bookings.create') }}" class="bg-green-600 px-4 py-2 rounded font-bold text-sm hover:bg-green-700 transition">PESAN ALAT</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 px-4 py-2 rounded font-bold text-sm">LOGOUT</button>
            </form>
        </div>
    </header>

    <main class="flex-grow p-6 lg:p-12">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Jadwal Peminjaman Anda</h2>

            @if(session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg shadow mb-6 text-center font-bold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500 text-white p-4 rounded-lg shadow mb-6 text-center font-bold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid gap-6">
                @forelse($myBookings as $booking)
                    <div class="bg-white rounded-2xl shadow-xl p-8 border-2 {{ $booking->checked_in_at ? 'border-green-500' : 'border-gray-200' }}">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">{{ $booking->equipment->name }}</h3>
                                <p class="text-gray-500">{{ $booking->start_time->format('H:i') }} - {{ $booking->end_time->format('H:i') }} ({{ $booking->start_time->format('d M Y') }})</p>
                            </div>
                            <div class="text-right">
                                @if($booking->checked_in_at)
                                    <span class="bg-green-100 text-green-800 px-4 py-1 rounded-full font-bold text-sm">AKTIF</span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-4 py-1 rounded-full font-bold text-sm">MENUNGGU</span>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            @if(!$booking->checked_in_at)
                                <form action="{{ url('/check-in/'.$booking->id) }}" method="POST" class="col-span-2">
                                    @csrf
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-lg text-xl font-bold transition duration-200">
                                        Check-in
                                    </button>
                                </form>
                            @else
                                <form action="{{ url('/check-out/'.$booking->id) }}" method="POST" class="col-span-2">
                                    @csrf
                                    <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white py-4 rounded-lg text-xl font-bold transition duration-200">
                                        Check-out
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow p-12 text-center text-gray-500 border-2 border-dashed border-gray-300">
                        <p class="text-xl">Tidak ada jadwal peminjaman Anda yang siap check-in.</p>
                        <p class="mt-2 text-sm">Klik "PESAN ALAT" untuk meminjam barang baru.</p>
                    </div>
                @endforelse
            </div>

            <!-- List Seluruh Peminjaman untuk Referensi -->
            <div class="mt-16">
                <h2 class="text-2xl font-bold text-gray-700 mb-4 text-center">Jadwal Penggunaan Studio (Seluruh Member)</h2>
                <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Alat / Gedung</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Peminjam</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($allBookings as $booking)
                                <tr class="{{ $booking->user_id === auth()->id() ? 'bg-blue-50' : '' }}">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $booking->equipment->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $booking->user->name ?? 'User' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $booking->start_time->format('d M, H:i') }} - {{ $booking->end_time->format('H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500 text-sm">Belum ada jadwal penggunaan terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <footer class="p-6 text-center text-gray-400 text-sm">
        &copy; 2026 Smart-Hub Creative Community. Sesuai Standar UTS Pemrograman Fullstack.
    </footer>

</body>
</html>
