<?php

namespace App\Services\Admin;

use App\Models\Performance;
use App\Models\Seat;
use Illuminate\Support\Facades\DB;

class AdminPerformanceService
{
    public function getAllPerformances()
    {
        return Performance::orderBy('date', 'desc')->get();
    }

    public function createPerformance(array $data): Performance
    {
        $data['total_seats'] = Seat::count();
        return Performance::create($data);
    }

    public function updatePerformance(Performance $performance, array $data): void
    {
        $performance->update($data);
    }

    public function deletePerformance(Performance $performance): void
    {
        DB::transaction(function () use ($performance) {
            $performance->bookings()
                ->where('status', 'active')
                ->update(['status' => 'cancelled']);

            $performance->delete();
        });
    }

    public function getTotalSeatsCount()
    {
        return Seat::count();
    }
}
