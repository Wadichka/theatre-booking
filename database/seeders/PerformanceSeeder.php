<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PerformanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $totalSeats = \App\Models\Seat::count();

        \App\Models\Performance::create([
            'title' => 'Вишнёвый сад',
            'description' => 'Комедия в четырёх действиях Антона Чехова',
            'date' => now()->addDays(5)->setTime(19, 0),
            'price' => 1500,
            'total_seats' => $totalSeats,
        ]);

        \App\Models\Performance::create([
            'title' => 'Гамлет',
            'description' => 'Трагедия Уильяма Шекспира',
            'date' => now()->addDays(12)->setTime(18, 30),
            'price' => 2000,
            'total_seats' => $totalSeats,
        ]);

        \App\Models\Performance::create([
            'title' => 'Чайка',
            'description' => 'Комедия Антона Чехова',
            'date' => now()->addDays(20)->setTime(19, 0),
            'price' => 1200,
            'total_seats' => $totalSeats,
        ]);
    }
}
