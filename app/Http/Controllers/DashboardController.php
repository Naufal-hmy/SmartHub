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
        
        // Member's own bookings for action
        $myBookings = Booking::with('equipment')
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->orderBy('start_time', 'asc')
            ->get();

        // All bookings for reference (to see what is taken)
        $allBookings = Booking::with(['user', 'equipment'])
            ->where('status', 'approved')
            ->orderBy('start_time', 'asc')
            ->get();

        return \Inertia\Inertia::render('Dashboard/Index', [
            'myBookings' => $myBookings,
            'allBookings' => $allBookings
        ]);
    }
}
