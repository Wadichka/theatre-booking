<?php

namespace App\Http\Controllers;

use App\Services\BookingService;
use App\Models\Performance;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class BookingController extends Controller
{
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function store(Request $request, Performance $performance)
    {
        $request->validate([
            'seats' => 'required|array|min:1',
            'seats.*' => 'exists:seats,id',
        ]);

        try {
            $booking = $this->bookingService->bookSeats(
                $performance,
                $request->seats,
                Auth::user()
            );
            return redirect()->route('dashboard')
                ->with('success', 'Бронирование успешно создано!');
        } catch (RuntimeException $e) {
            return back()->withErrors(['seats' => $e->getMessage()]);
        }
    }

    public function cancel(Booking $booking)
    {
        try {
            $this->bookingService->cancelBooking($booking, Auth::user());
            return back()->with('success', 'Бронь отменена.');
        } catch (RuntimeException $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
