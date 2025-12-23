<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookingDay;
use App\Models\BookingTimeSlot;
use Carbon\Carbon;

class BookingDemoSeeder extends Seeder
{
    public function run()
    {
        // create 10 days from today
        for ($i=0; $i < 10; $i++) {
            $date = Carbon::today()->addDays($i);
            $status = ['blue','green','yellow','red'][array_rand(['blue','green','yellow','red'])];
            $slotsCount = $status === 'red' ? 0 : 5;
            $day = BookingDay::create([
                'date' => $date->toDateString(),
                'status' => $status,
                'available_slots' => $slotsCount,
            ]);

            if ($status !== 'red') {
                // create 4 sample times
                $times = ['09:00','10:30','13:00','15:30','17:00'];
                foreach ($times as $t) {
                    BookingTimeSlot::create([
                        'booking_day_id' => $day->id,
                        'time' => $t,
                        'capacity' => 1,
                        'booked' => 0,
                        'available' => true,
                    ]);
                }
            }
        }
    }
}
