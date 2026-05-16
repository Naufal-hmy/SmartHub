<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TabletController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Member's own bookings for action
        $myBookings = Booking::with('equipment')
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereNull('checked_out_at')
            ->orderBy('start_time', 'asc')
            ->get();

        // All bookings for reference (to see what is taken)
        $allBookings = Booking::with(['equipment', 'user'])
            ->where('end_time', '>', now())
            ->where('status', 'approved')
            ->orderBy('start_time', 'asc')
            ->get();

        return view('tablet.index', compact('myBookings', 'allBookings'));
    }
}
