<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $fillable = ['row', 'number'];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_seat');
    }
}
