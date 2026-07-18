<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Auto-checkout for bookings that have passed their end_time
        $expiredBookings = Booking::with('equipment')
            ->where('status', 'approved')
            ->whereNull('checked_out_at')
            ->where('end_time', '<', now())
            ->get();

        foreach ($expiredBookings as $b) {
            $b->update(['checked_out_at' => $b->end_time]);
            if ($b->equipment) {
                $b->equipment->update(['status' => 'available']);
            }
        }

        // Member's own bookings for action (only those not checked out)
        $myBookings = Booking::with('equipment')
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->whereNull('checked_out_at')
            ->orderBy('start_time', 'asc')
            ->get();

        // All bookings for reference (to see what is taken)
        $allBookings = Booking::with(['user', 'equipment'])
            ->where('status', 'approved')
            ->whereNull('checked_out_at')
            ->orderBy('start_time', 'asc')
            ->get();

        return \Inertia\Inertia::render('Dashboard/Index', [
            'myBookings' => $myBookings,
            'allBookings' => $allBookings
        ]);
    }
}
