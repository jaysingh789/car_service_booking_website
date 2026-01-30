<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'car_maker',
        'car_model',
        'full_name',
        'phone',
        'email',
        'notes',
        'service_id',
        'booking_day',
        'booking_time',
        'status'
    ];

    // car maker name 


     public function getServicesAttribute()
    {
        $ids = array_filter(explode(',', $this->service_id));
    $names = Service::whereIn('id', $ids)->pluck('name')->toArray();
    return implode(', ', $names);
    }

    //can you return the every service name with count like 1 name <br> 2 name



    public function getServicesListAttribute()
{
    if (!$this->service_id && !$this->service_names) {
        return '';
    }

    $ids = array_filter(explode(',', $this->service_id));

    $services = Service::whereIn('id', $ids)->pluck('name')->toArray();

    if (count($services) == 0) {
       $services = explode(',', $this->service_names);
    }

    $output = [];

    foreach ($services as $index => $name) {
        $output[] = ($index + 1) . '. ' . $name;
    }

    return implode('<br>', $output);
}

//booking_time_slot_id
    public function timeSlot()
    {
        return $this->belongsTo(BookingTimeSlot::class, 'booking_time_slot_id');
    }





    


}
