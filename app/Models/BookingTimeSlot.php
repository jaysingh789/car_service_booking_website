<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingTimeSlot extends Model
{
    use HasFactory;

    protected $fillable = ['booking_day_id',
        'slot_number',
        'start_time' ,
        'end_time' ,
        'capacity' ,
        'booked',
        'available',
        'note'];

    protected $casts = [
        'available' => 'boolean',
        'time' => 'string',
    ];

    public function day()
    {
        return $this->belongsTo(BookingDay::class, 'booking_day_id');
    }

    public function remaining()
    {
        return max(0, $this->capacity - $this->booked);
    }

    public function booking()
    {
        //booking_time_slot_id in booking
        return $this->hasOne(Booking::class, 'booking_time_slot_id');
    }
}
