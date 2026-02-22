<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['user_id', 'performance_id', 'booking_date', 'total_price', 'status'];

    protected $casts = [
        'booking_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function performance()
    {
        return $this->belongsTo(Performance::class)->withTrashed();
    }

    public function seats()
    {
        return $this->belongsToMany(Seat::class, 'booking_seat');
    }
}
