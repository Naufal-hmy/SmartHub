// app/Http/Controllers/Api/CheckInController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class CheckInController extends Controller {
    public function checkIn(Request $request, $id) {
        $booking = Booking::with('equipment')->findOrFail($id);

        // Update status check-in dan status alat [cite: 85, 112]
        $booking->update(['checked_in_at' => now()]);
        $booking->equipment->update(['status' => 'borrowed']);

        return response()->json([
            'status' => 'success',
            'message' => 'Check-in peralatan berhasil dicatat',
            'data' => $booking
        ], 200);
    }
}

public function checkIn(Request $request, $bookingId) {
    $booking = Booking::findOrFail($bookingId);
    
    $booking->update([
        'checked_in_at' => now(),
    ]);

    $booking->equipment->update(['status' => 'borrowed']);

    return response()->json([
        'message' => 'Check-in berhasil dilakukan secara real-time',
        'data' => $booking
    ], 200);
}