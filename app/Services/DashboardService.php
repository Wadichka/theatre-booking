<?php

namespace App\Services;

use App\Models\User;

class DashboardService
{
    public function getUserBookings(User $user)
    {
        return $user->bookings()
            ->with('performance', 'seats')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
