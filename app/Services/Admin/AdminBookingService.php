<?php

namespace App\Services\Admin;

use App\Models\Booking;
use App\Models\Performance;

class AdminBookingService
{
    public function getFilteredBookings($status = null, $performanceId = null)
    {
        $query = Booking::with('user', 'performance', 'seats');

        if ($status) {
            $query->where('status', $status);
        }

        if ($performanceId) {
            $query->where('performance_id', $performanceId);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getAllPerformancesForFilter()
    {
        return Performance::orderBy('title')->get();
    }

    public function cancelBooking(Booking $booking): void
    {
        $booking->update(['status' => 'cancelled']);
    }
}
