<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Performance;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BookingService
{
    public function bookSeats(Performance $performance, array $seatIds, User $user): Booking
    {
        $occupiedSeatIds = DB::table('bookings')
            ->join('booking_seat', 'bookings.id', '=', 'booking_seat.booking_id')
            ->where('bookings.performance_id', $performance->id)
            ->where('bookings.status', 'active')
            ->whereIn('booking_seat.seat_id', $seatIds)
            ->pluck('booking_seat.seat_id')
            ->toArray();

        if (!empty($occupiedSeatIds)) {
            throw new RuntimeException('Некоторые из выбранных мест уже заняты.');
        }

        return DB::transaction(function () use ($performance, $seatIds, $user) {
            $booking = Booking::create([
                'user_id' => $user->id,
                'performance_id' => $performance->id,
                'booking_date' => now(),
                'total_price' => $performance->price * count($seatIds),
                'status' => 'active',
            ]);

            $booking->seats()->attach($seatIds);

            return $booking;
        });
    }

    public function cancelBooking(Booking $booking, User $user): void
    {
        if ($booking->user_id !== $user->id) {
            throw new RuntimeException('Вы не можете отменить чужую бронь.');
        }

        if ($booking->status !== 'active') {
            throw new RuntimeException('Эта бронь уже отменена.');
        }

        $booking->update(['status' => 'cancelled']);
    }
}
