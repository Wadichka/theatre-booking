<?php

namespace App\Services;

use App\Models\Performance;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerformanceService
{
    public function getUpcomingPerformances(Request $request)
    {
        $query = Performance::where('date', '>', now())
            ->whereNull('deleted_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $sortField = $request->get('sort_by', 'date');
        $sortOrder = $request->get('order', 'ask');

        if (!in_array($sortField, ['date', 'price'])) {
            $sortField = 'date';
        }

        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        return $query->orderBy($sortField, $sortOrder)->get();
    }

    public function getPerformanceWithOccupiedSeats(Performance $performance): array
    {
        $seats = Seat::orderBy('row')->orderBy('number')->get();

        $occupiedSeatIds = DB::table('bookings')
            ->join('booking_seat', 'bookings.id', '=', 'booking_seat.booking_id')
            ->where('bookings.performance_id', $performance->id)
            ->where('bookings.status', 'active')
            ->pluck('booking_seat.seat_id')
            ->toArray();

        $seatsByRow = $seats->groupBy('row');

        return [
            'seatsByRow' => $seatsByRow,
            'occupiedSeatIds' => $occupiedSeatIds,
        ];
    }
}
