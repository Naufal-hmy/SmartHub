<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman - Smart-Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-prof-blue { background-color: #2c3e50; }
        .text-prof-blue { color: #2c3e50; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    <nav class="bg-prof-blue shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center space-x-4">
                    <h1 class="text-white text-xl font-bold tracking-widest">SMART-HUB</h1>
                    <div class="hidden md:block border-l border-gray-600 pl-4 space-x-2">
                        <a href="{{ route('equipments.index') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Peralatan</a>
                        <a href="{{ route('bookings.index') }}" class="text-white bg-gray-800 px-3 py-2 rounded-md text-sm font-medium">Jadwal Peminjaman</a>
                        <a href="{{ route('users.index') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Pengguna</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300 text-sm">Admin: {{ auth()->user()->name ?? 'Admin' }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-gray-700">Edit Jadwal Peminjaman</h2>
            <a href="{{ route('bookings.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">Kembali ke Daftar Peminjaman</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200 p-6">
            <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Pengguna / Peminjam</label>
                    <select name="user_id" id="user_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('user_id') border-red-500 @enderror">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="equipment_id" class="block text-sm font-medium text-gray-700 mb-1">Peralatan</label>
                    <select name="equipment_id" id="equipment_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('equipment_id') border-red-500 @enderror">
                        @foreach($equipments as $equipment)
                            <option value="{{ $equipment->id }}" {{ old('equipment_id', $booking->equipment_id) == $equipment->id ? 'selected' : '' }}>{{ $equipment->name }}</option>
                        @endforeach
                    </select>
                    @error('equipment_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai</label>
                    <input type="datetime-local" name="start_time" id="start_time" value="{{ old('start_time', $booking->start_time->format('Y-m-d\TH:i')) }}" required 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('start_time') border-red-500 @enderror">
                    @error('start_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai</label>
                    <input type="datetime-local" name="end_time" id="end_time" value="{{ old('end_time', $booking->end_time->format('Y-m-d\TH:i')) }}" required 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('end_time') border-red-500 @enderror">
                    @error('end_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-prof-blue hover:bg-opacity-90 text-white px-5 py-2 rounded shadow text-sm font-medium transition duration-200">
                        Update Jadwal
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
