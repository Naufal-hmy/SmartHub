@extends('layouts.app')

@section('title', 'Tambah Peminjaman - Smart-Hub')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-semibold text-gray-700">Tambah Jadwal Peminjaman</h2>
        <a href="{{ auth()->user()->role === 'admin' ? route('bookings.index') : route('tablet.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">Kembali</a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200 p-6 max-w-2xl mx-auto">
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            
            <div class="mb-4 {{ auth()->user()->role === 'admin' ? '' : 'hidden' }}">
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Pengguna / Peminjam</label>
                <select name="user_id" id="user_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('user_id') border-red-500 @enderror">
                    @if(auth()->user()->role === 'admin')
                        <option value="">Pilih Pengguna...</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    @else
                        <option value="{{ auth()->id() }}" selected>{{ auth()->user()->name }}</option>
                    @endif
                </select>
                @error('user_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="equipment_id" class="block text-sm font-medium text-gray-700 mb-1">Peralatan Studio</label>
                <select name="equipment_id" id="equipment_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('equipment_id') border-red-500 @enderror">
                    <option value="">Pilih Peralatan...</option>
                    @foreach($equipments as $equipment)
                        <option value="{{ $equipment->id }}" {{ old('equipment_id') == $equipment->id ? 'selected' : '' }}>
                            {{ $equipment->name }} ({{ $equipment->status }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">* Anda tetap bisa memesan alat yang sedang "borrowed" untuk jadwal di masa depan.</p>
                @error('equipment_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="booking_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Peminjaman</label>
                <input type="date" name="booking_date" id="booking_date" value="{{ old('booking_date', date('Y-m-d')) }}" required 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="start_hour" class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai</label>
                    <input type="time" name="start_hour" id="start_hour" value="{{ old('start_hour') }}" required 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="end_hour" class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai</label>
                    <input type="time" name="end_hour" id="end_hour" value="{{ old('end_hour') }}" required 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Info Jadwal Terisi -->
            <div id="schedule-info" class="mb-6 p-4 bg-orange-50 border border-orange-200 rounded-lg hidden">
                <h4 class="text-sm font-bold text-orange-800 mb-2">⚠️ Jadwal Terisi (Sudah Disetujui):</h4>
                <ul id="taken-list" class="text-xs text-orange-700 list-disc list-inside">
                    @foreach($takenBookings as $tb)
                        <li class="taken-item" data-eq="{{ $tb->equipment_id }}">
                            {{ $tb->start_time->format('d M') }}: {{ $tb->start_time->format('H:i') }} - {{ $tb->end_time->format('H:i') }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-prof-blue hover:bg-opacity-90 text-white px-5 py-3 rounded-lg shadow text-lg font-bold transition duration-200 w-full md:w-auto">
                    KIRIM PERMOHONAN PINJAM
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('equipment_id').addEventListener('change', function() {
        const eqId = this.value;
        const items = document.querySelectorAll('.taken-item');
        const infoBox = document.getElementById('schedule-info');
        let hasMatch = false;

        items.forEach(item => {
            if (item.getAttribute('data-eq') == eqId) {
                item.classList.remove('hidden');
                hasMatch = true;
            } else {
                item.classList.add('hidden');
            }
        });

        if (hasMatch && eqId !== "") {
            infoBox.classList.remove('hidden');
        } else {
            infoBox.classList.add('hidden');
        }
    });
</script>
@endsection
