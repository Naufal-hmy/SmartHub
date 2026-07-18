<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $this->syncExpiredBookings();
        
        $query = Booking::with(['user', 'equipment'])->orderBy('created_at', 'desc');
        
        if (auth()->user()->role === 'member') {
            $query->where('user_id', auth()->id());
        }
        
        $bookings = $query->get();
        return \Inertia\Inertia::render('Transaction/Index', [
            'bookings' => $bookings
        ]);
    }

    private function syncExpiredBookings()
    {
        // 1. Ambil semua peralatan
        $equipments = Equipment::all();

        foreach ($equipments as $equipment) {
            // 2. Cek apakah ada booking yang SEDANG AKTIF (sudah check-in tapi belum check-out)
            $activeBooking = Booking::where('equipment_id', $equipment->id)
                ->whereNotNull('checked_in_at')
                ->whereNull('checked_out_at')
                ->first();

            // 3. Update status alat secara akurat
            if ($activeBooking) {
                $equipment->update(['status' => 'borrowed']);
            } else {
                $equipment->update(['status' => 'available']);
            }
        }

        // 4. Tutup otomatis booking yang sudah melewati batas waktu (Auto-available)
        Booking::where('end_time', '<', now())
            ->whereNotNull('checked_in_at')
            ->whereNull('checked_out_at')
            ->update(['checked_out_at' => now()]);
    }


    public function create()
    {
        $users = in_array(auth()->user()->role, ['superadmin', 'admin']) ? User::all() : collect([auth()->user()]);
        $equipments = Equipment::all();
        // Ambil semua booking yang sudah disetujui untuk referensi ketersediaan
        $takenBookings = Booking::with(['user', 'equipment'])
            ->where('status', 'approved')
            ->where('end_time', '>', now())
            ->get();
            
        return \Inertia\Inertia::render('Transaction/Create', [
            'users' => $users,
            'equipments' => $equipments,
            'takenBookings' => $takenBookings
        ]);
    }

    public function store(Request $request)
    {
        // Jika member, paksa user_id ke ID diri sendiri
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            $request->merge(['user_id' => auth()->id()]);
        }

        // Gabungkan tanggal dengan jam mulai dan jam selesai
        $request->merge([
            'start_time' => $request->booking_date . ' ' . $request->start_hour,
            'end_time' => $request->booking_date . ' ' . $request->end_hour,
        ]);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'equipment_id' => 'required|exists:equipments,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        // Logic Sederhana: Hanya blokir jika SUDAH ADA jadwal yang di-APPROVE oleh Admin
        $overlap = Booking::where('equipment_id', $request->equipment_id)
            ->where('status', 'approved')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })->exists();

        if ($overlap) {
            return back()->withErrors(['equipment_id' => 'Alat sudah dipesan dan DISETUJUI oleh orang lain di jam tersebut.'])->withInput();
        }

        Booking::create($validated);
        
        return redirect()->route('bookings.index')->with('message', 'Jadwal Peminjaman berhasil ditambahkan.');
    }

    public function edit(Booking $booking)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Akses ditolak. Hanya Superadmin yang dapat mengubah data.');
        }
        $users = User::all();
        $equipments = Equipment::all();
        return \Inertia\Inertia::render('Transaction/Edit', [
            'booking' => $booking,
            'users' => $users,
            'equipments' => $equipments
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403);
        }
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'equipment_id' => 'required|exists:equipments,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        // Logic Flaw Fix: Check for overlapping bookings (excluding current and REJECTED)
        $overlap = Booking::where('equipment_id', $request->equipment_id)
            ->where('id', '!=', $booking->id)
            ->where('status', '!=', 'rejected')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                          ->where('end_time', '>=', $request->end_time);
                    });
            })->exists();

        if ($overlap) {
            return back()->withErrors(['equipment_id' => 'Alat sudah dipesan untuk jadwal tersebut.'])->withInput();
        }

        $booking->update($validated);
        return redirect()->route('bookings.index')->with('message', 'Jadwal Peminjaman berhasil diubah.');
    }

    public function destroy(Booking $booking)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403);
        }
        $booking->delete();
        return redirect()->route('bookings.index')->with('message', 'Jadwal Peminjaman berhasil dihapus.');
    }

    public function approve(Booking $booking)
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Hanya Admin/Superadmin yang dapat menyetujui peminjaman.');
        }
        
        // Double check for overlap again before approving (to be safe)
        $overlap = Booking::where('equipment_id', $booking->equipment_id)
            ->where('id', '!=', $booking->id)
            ->where('status', 'approved') // Check against already approved ones
            ->where(function ($query) use ($booking) {
                $query->whereBetween('start_time', [$booking->start_time, $booking->end_time])
                    ->orWhereBetween('end_time', [$booking->start_time, $booking->end_time]);
            })->exists();

        if ($overlap) {
            return back()->withErrors(['error' => 'Gagal menyetujui. Sudah ada peminjaman lain yang disetujui di jam yang sama.']);
        }

        $booking->update(['status' => 'approved']);

        // Jika waktu peminjaman sudah dimulai, langsung ubah status alat ke borrowed
        if ($booking->start_time <= now() && $booking->end_time >= now()) {
            $booking->equipment->update(['status' => 'borrowed']);
        }

        return back()->with('message', 'Peminjaman disetujui.');
    }

    public function reject(Booking $booking)
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Hanya Admin/Superadmin yang dapat menolak peminjaman.');
        }
        $booking->update(['status' => 'rejected']);
        return back()->with('message', 'Peminjaman ditolak.');
    }
}
