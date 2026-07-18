<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function checkIn(Request $request, $id)
    {
        $booking = Booking::with('equipment')->findOrFail($id);
        $user = auth()->user();

        // Security Fix: Ensure the authenticated user owns this booking OR is admin/superadmin
        if ($booking->user_id !== $user->id && !in_array($user->role, ['superadmin', 'admin'])) {
            return $this->handleResponse($request, 'error', 'Anda tidak memiliki otoritas.', 403);
        }

        if ($booking->status !== 'approved') {
            return $this->handleResponse($request, 'error', 'Peminjaman belum disetujui Admin.', 400);
        }

        if ($booking->checked_in_at) {
            return $this->handleResponse($request, 'error', 'Sudah check-in.', 400);
        }

        $booking->update(['checked_in_at' => now()]);
        $booking->equipment->update(['status' => 'borrowed']);

        return $this->handleResponse($request, 'success', 'Check-in berhasil dicatat secara real-time.');
    }

    public function checkOut(Request $request, $id)
    {
        $booking = Booking::with('equipment')->findOrFail($id);
        $user = auth()->user();

        if ($booking->user_id !== $user->id && !in_array($user->role, ['superadmin', 'admin'])) {
            return $this->handleResponse($request, 'error', 'Anda tidak memiliki otoritas.', 403);
        }

        if (!$booking->checked_in_at) {
            return $this->handleResponse($request, 'error', 'Alat belum di-check-in.', 400);
        }

        if ($booking->checked_out_at) {
            return $this->handleResponse($request, 'error', 'Sudah check-out.', 400);
        }

        $booking->update(['checked_out_at' => now()]);
        $booking->equipment->update(['status' => 'available']);

        return $this->handleResponse($request, 'success', 'Check-out berhasil. Alat kembali tersedia.');
    }

    private function handleResponse(Request $request, $status, $message, $code = 200)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['status' => $status, 'message' => $message], $code);
        }

        return redirect()->back()->with($status, $message);
    }
}