<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart-Hub Management System')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-prof-blue { background-color: #2c3e50; }
        .text-prof-blue { color: #2c3e50; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <!-- Top Navigation -->
    <nav class="bg-prof-blue shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center space-x-4">
                    <h1 class="text-white text-xl font-bold tracking-widest">SMART-HUB</h1>
                    <div class="hidden md:block border-l border-gray-600 pl-4 space-x-2">
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('equipments.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('equipments.*') ? 'text-white bg-gray-800' : 'text-gray-300 hover:text-white' }}">Peralatan</a>
                            <a href="{{ route('bookings.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('bookings.*') ? 'text-white bg-gray-800' : 'text-gray-300 hover:text-white' }}">Jadwal Peminjaman</a>
                            <a href="{{ route('users.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('users.*') ? 'text-white bg-gray-800' : 'text-gray-300 hover:text-white' }}">Pengguna</a>
                        @else
                            <a href="{{ route('tablet.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tablet.*') ? 'text-white bg-gray-800' : 'text-gray-300 hover:text-white' }}">Tablet Check-in</a>
                        @endif
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300 text-sm">
                        {{ auth()->user()->role === 'admin' ? 'Admin' : 'Member' }}: {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
