<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alat - Smart-Hub Management System</title>
    <!-- Tailwind CSS CDN -->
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
                        <a href="{{ route('equipments.index') }}" class="text-white bg-gray-800 px-3 py-2 rounded-md text-sm font-medium">Peralatan</a>
                        <a href="{{ route('bookings.index') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Jadwal Peminjaman</a>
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
            <h2 class="text-2xl font-semibold text-gray-700">Edit Peralatan</h2>
            <a href="{{ route('equipments.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">Kembali ke Inventaris</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200 p-6">
            <form action="{{ route('equipments.update', $equipment->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Alat</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $equipment->name) }}" required 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $equipment->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
                        <option value="available" {{ old('status', $equipment->status) == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="borrowed" {{ old('status', $equipment->status) == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-prof-blue hover:bg-opacity-90 text-white px-5 py-2 rounded shadow text-sm font-medium transition duration-200">
                        Update Alat
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
