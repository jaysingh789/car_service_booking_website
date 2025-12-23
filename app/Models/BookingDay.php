<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingDay extends Model
{
    use HasFactory;

    protected $fillable = ['date','status','available_slots'];

    protected $casts = [
        'date' => 'date',
    ];

    public function timeslots()
    {
        return $this->hasMany(BookingTimeSlot::class);
    }

    // Accessor to get only available slots
    public function getAvailableSlotsAttribute()
    {
        return $this->timeslots()->where('available', 1)->count();
    }
}
