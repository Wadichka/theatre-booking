<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Booking;
use App\Services\Admin\AdminBookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected AdminBookingService $adminBookingService;

    public function __construct(AdminBookingService $adminBookingService)
    {
        $this->adminBookingService = $adminBookingService;
    }

    public function index(Request $request)
    {
        $bookings = $this->adminBookingService->getFilteredBookings(
            $request->status,
            $request->performance_id
        );

        $performances = $this->adminBookingService->getAllPerformancesForFilter();

        return view('admin.bookings.index', compact('bookings', 'performances'));
    }

    public function cancel(Booking $booking)
    {
        $this->adminBookingService->cancelBooking($booking);
        return back()->with('success', 'Бронирование отменено администратором.');
    }
}
