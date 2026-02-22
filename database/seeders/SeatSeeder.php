<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $rows = 10;
        $seatsPerRow = 10;

        for ($row = 1; $row <= $rows; $row++) {
            for ($number = 1; $number <= $seatsPerRow; $number++) {
                \App\Models\Seat::create([
                    'row' => $row,
                    'number' => $number,
                ]);
            }
        }
    }
}
