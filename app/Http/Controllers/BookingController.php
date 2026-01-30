<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CarMaker;
use App\Models\CarModel;
use App\Models\DateSlot;
use App\Models\Service;
use App\Models\ServiceMenu;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use App\Models\BookingDay;
use App\Models\BookingTimeSlot;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\Admin\BookingController as AdminBookingController;

use Carbon\CarbonPeriod;
use DB;


class BookingController extends Controller
{
    // Calendar view
    public function booking(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        $first = Carbon::create($year, $month, 1);
        $daysInMonth = $first->daysInMonth;
        $startOfMonth = $first->startOfMonth();
        $calendarDays = [];

        // Build an array of day objects for the month (simple)
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::create($year, $month, $d);
            $calendarDays[] = [
                'day' => $d,
                'full' => $date->toDateString(),
            ];
        }

        $days = BookingDay::whereBetween('date', [$first->toDateString(), $first->copy()->endOfMonth()->toDateString()])
            ->get()
            ->keyBy(function ($item) {
                return $item->date->toDateString();
            });

        // $dates =  DateSlot::all()->keyBy('date');
        // $timeSlots = TimeSlot::where('active', 1)->get();


        // Controller
        $services = Service::orderBy('short_order', 'DESC')->get()->toArray();

        $serviceMenus = ServiceMenu::orderBy('short_order', 'DESC')->get();

        return view('booking', compact('calendarDays', 'days', 'month', 'year', 'services', 'serviceMenus'));
    }


    public function ajaxCalendar(Request $request)
    {
        $month = $request->get('month');
        $year = $request->get('year');

        if (!$month || !$year) {
            return response()->json(['error' => 'Invalid month/year'], 400);
        }

        $first = Carbon::create($year, $month, 1);
        $daysInMonth = $first->daysInMonth;

        $calendarDays = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::create($year, $month, $d);
            $calendarDays[] = [
                'day' => $d,
                'full' => $date->toDateString(),
            ];
        }

        // fetch BookingDay
        $days = BookingDay::whereBetween('date', [
            $first->toDateString(),
            $first->copy()->endOfMonth()->toDateString()
        ])
            ->get()
            ->keyBy(function ($item) {
                return $item->date->toDateString();
            });

        // return partial blade view
        $html = view('components.calendar', compact('calendarDays', 'days', 'month', 'year'))->render();

        return response()->json([
            'html' => $html,
            'monthName' => $first->format('F Y'),
            'month' => $month,
            'year' => $year
        ]);
    }

    public function getSlots(Request $request)
    {
        $request->validate(['date' => 'required|date']);

        $min_time = (int) $request->get('min_time', 0); // minutes
        $date = $request->date;

        $day = BookingDay::where('date', $date)->first();

        if (!$day) {
            return response()->json(['slots' => []]);
        }

        // Fetch slots
        $slots = $day->timeslots()
            ->where('available', true)
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'time' => $s->time,
                    'start_time' => date('H:i', strtotime($s->start_time)),
                    'end_time' => date('H:i', strtotime($s->end_time)),
                    'available' => $s->available,
                    'duration' => (strtotime($s->end_time) - strtotime($s->start_time)) / 60 // duration in mins
                ];
            })
            // filter by min_time
            ->filter(function ($slot) use ($min_time) {
                return $slot['duration'] >= $min_time;
            })
            ->values(); // reset array index

        return response()->json(['slots' => $slots, 'day' => $day]);
    }


    public function store(Request $request)
    {


        $request->validate([
            'car_model' => 'required',
            'car_maker' => 'required',
            'car_number' => 'required',
            'full_name' => 'required',
            'phone' => 'required',
            'email' => 'nullable',
            'selected_services' => 'required',
            'selected_day' => 'required',
            'selected_time' => 'required',
        ]);

        $day = BookingDay::firstOrCreate(['date' => $request->selected_day], ['status' => 'green']);



        $minutes = intval($request->min_time);
        $startTime = $request->selected_time;
        $parts = explode(':', $request->selected_time);
        $base = Carbon::createFromTime(intval($parts[0]), intval($parts[1]), 0);
        $endTime = $base->copy()->addMinutes($minutes)->format('H:i');



        $check = BookingTimeSlot::where('booking_day_id', $day->id)
            ->where('slot_number', request()->booking_time_slot)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where('start_time', '<=', $endTime)
                    ->where('end_time', '>=', $startTime);
            })
            ->lockForUpdate()
            ->exists();

        if ($check) {
            return redirect()->back()->withInput()->withErrors(['selected_time' => 'The selected time slot is no longer available. Please choose a different time.']);
        }



        $slot = BookingTimeSlot::create([
            'booking_day_id' => $day->id,
            'slot_number' => request()->booking_time_slot,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'available' => 0,
        ]);

        $booking = new Booking();
        $booking->car_model = $request->car_model;
        $booking->car_maker = $request->car_maker;
        $booking->car_number = $request->car_number;
        $booking->car_size = $request->car_size;
        $booking->full_name = $request->full_name;
        $booking->phone = $request->phone;
        $booking->email = $request->email;
        $booking->service_id = $request->selected_services;
        $booking->booking_day = $request->selected_day;
        $booking->booking_time = $request->selected_time;
        $booking->booking_time_slot_id = $slot->id;
        $booking->amount = $request->amount;
        $booking->total_time = $request->min_time;
        $booking->notes = $request->notes;
        $booking->created_by = $request->created_by??'user';
        $booking->status = 'confirmed';
        $booking->save();

        // $slot = BookingTimeSlot::find($request->booking_time_slot);
        // $slot->available = 0;
        // $slot->save();

        try {
            // $whasapp = new WhatsappApiController();
            // $whasapp->sendWhatsAppConfirmation($booking);

            if ($booking->email) {

                Mail::send('emails.booking_confirm', [
                    'customer_name' => $booking->full_name,
                    'booking_id' => $booking->id,
                    'car_model' => $booking->car_maker . '/' . $booking->car_model,
                    'service_name' => $booking->services,
                    'date_time' => $booking->booking_day . ' ' . $booking->booking_time,
                    'reschedule_link' => route('booking.reschedule', $booking->id),
                    'cancel_link' => route('booking.cancel', $booking->id),
                ], function ($message) use ($booking) {
                    $message->to($booking->email)
                        ->subject('Booking Confirmed – KeePer LABO Singapore');
                });
            }
        } catch (\Throwable $th) {
            //throw $th;
        }



        return redirect()->route('booking.thankyou', $booking->id)->with('success', 'Booking created successfully!');

    }


    public function getCarMakers()
    {
        $makers = CarMaker::where('status', 1)->orderBy('name')->get();
        return response()->json($makers);
    }

    public function getCarModels($maker_id)
    {
        $models = CarModel::where('car_maker_id', $maker_id)
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        return response()->json($models);
    }


    public function thankyou($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);
        $history = Booking::where('car_number', $booking->car_number)
            ->where('car_maker', $booking->car_maker)
            ->where('car_model', $booking->car_model)
            ->where('id', '!=', $booking->id)
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('thankyou', compact('booking', 'history'));
    }

    public function thankyouReschedule($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);
        $history = Booking::where('car_number', $booking->car_number)
            ->where('car_maker', $booking->car_maker)
            ->where('car_model', $booking->car_model)
            ->where('id', '!=', $booking->id)
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('thankyou_reschedule', compact('booking', 'history'));
    }


    public function cancelBooking(Booking $booking)
    {
        return view('cancel_booking', compact('booking'));
    }
    // cancel booking store
    public function cancelBookingStore(Request $request, Booking $booking)
    {

        $booking->status = 'cancelled';
        $booking->save();
        // free up the time slot
        $slot = BookingTimeSlot::find($booking->booking_time_slot_id);
        if ($slot) {
            $slot->delete();
        }


        // send email notification to customer

        Mail::send('emails.booking_cancel', [
            'customer_name' => $booking->full_name,
            'booking_id' => $booking->id,
            'car_model' => $booking->car_maker . '/' . $booking->car_model,
            'service_name' => $booking->services,
            'date_time' => $booking->booking_day . ' ' . $booking->booking_time,
        ], function ($message) use ($booking) {
            $message->to($booking->email)
                ->subject('Booking Cancelled – KeePer LABO Singapore');
        });


        return redirect()->back()->with('success', 'Booking cancelled!');
    }
    public function rescheduleBooking(Request $request, Booking $booking)
    {

        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        $first = Carbon::create($year, $month, 1);
        $daysInMonth = $first->daysInMonth;
        $startOfMonth = $first->startOfMonth();
        $calendarDays = [];

        // Build an array of day objects for the month (simple)
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::create($year, $month, $d);
            $calendarDays[] = [
                'day' => $d,
                'full' => $date->toDateString(),
            ];
        }

        $days = BookingDay::whereBetween('date', [$first->toDateString(), $first->copy()->endOfMonth()->toDateString()])
            ->get()
            ->keyBy(function ($item) {
                return $item->date->toDateString();
            });



        return view('reschedule_booking', compact('booking', 'calendarDays', 'days', 'month', 'year'));
    }

    public function rescheduleStore(Request $request)
    {


        $request->validate([
            'selected_day' => 'required',
            'selected_time' => 'required',
        ]);




        $booking = Booking::findOrFail($request->booking_id);

        $day = BookingDay::where('date', $request->selected_day)->first();
        // Free up old slot
        $oldSlot = BookingTimeSlot::find($booking->booking_time_slot_id);
        if ($oldSlot) {

            $minutes = intval($request->min_time);
            $startTime = $request->selected_time;
            $parts = explode(':', $request->selected_time);
            $base = Carbon::createFromTime(intval($parts[0]), intval($parts[1]), 0);
            $endTime = $base->copy()->addMinutes($minutes)->format('H:i');

            $oldSlot->booking_day_id = $day->id;
            $oldSlot->available = 0;
            $oldSlot->slot_number = $request->booking_time_slot;
            $oldSlot->start_time = $startTime;
            $oldSlot->end_time = $endTime;
            $oldSlot->save();

        }

        // Update booking
        $booking->booking_day = $request->selected_day;
        $booking->booking_time = $request->selected_time;
        $booking->booking_time_slot_id = $oldSlot->id ?? null;
        $booking->status = 'confirmed'; // reset status to pending
        $booking->save();

        try {
            // $whasapp = new WhatsappApiController();
            // $whasapp->sendWhatsAppReschedule($booking);

            if ($booking->email) {
                Mail::send('emails.booking_reschedule', [
                    'customer_name' => $booking->full_name,
                    'booking_id' => $booking->id,
                    'car_model' => $booking->car_maker . '/' . $booking->car_model,
                    'service_name' => $booking->services,
                    'date_time' => $booking->booking_day . ' ' . $booking->booking_time,
                    'reschedule_link' => route('booking.reschedule', $booking->id),
                    'cancel_link' => route('booking.cancel', $booking->id),
                ], function ($message) use ($booking) {
                    $message->to($booking->email)
                        ->subject('Booking Rescheduled – KeePer LABO Singapore');
                });
            }
        } catch (\Throwable $th) {
            //throw $th;
        }


        return redirect()->route('booking.thankyou.reschedule', $booking->id)->with('success', 'Booking rescheduled!');
    }
    public function predictSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'service_minutes' => 'required|integer|min:30'
        ]);

        $bookingDay = BookingDay::where('date', $request->date)->first();

        if (!$bookingDay) {
            $bookingDay = new BookingDay();
            $bookingDay->date = $request->date;
            $bookingDay->status = 'green';
            $bookingDay->save();

            // return response()->json(['available_slots' => []]);
        }

        $serviceMinutes = (int) $request->service_minutes;

        $dayStart = Carbon::parse($request->date . ' 09:00');
        $dayEnd = Carbon::parse($request->date . ' 19:00');
        $gap = 30;
        $slotRows = 5;

        // Generate start times
        $times = [];
        $time = $dayStart->copy();
        while ($time->lt($dayEnd)) {
            $times[] = $time->copy();
            $time->addMinutes($gap);
        }

        $availableSlots = [];

        foreach ($times as $start) {

            $end = $start->copy()->addMinutes($serviceMinutes);

            if ($end->gt($dayEnd)) {
                continue;
            }

            for ($row = 1; $row <= $slotRows; $row++) {

                // 🔥 SQL OVERLAP CHECK (THIS IS THE KEY)
                $hasConflict = BookingTimeSlot::where('booking_day_id', $bookingDay->id)
                    ->where('slot_number', $row)
                    ->where(function ($q) use ($start, $end) {
                        $q->whereRaw('? < end_time AND ? > start_time', [
                            $start->format('H:i:s'),
                            $end->format('H:i:s'),
                        ]);
                    })
                    ->exists();

                if (!$hasConflict) {
                    $availableSlots[] = [
                        'slot_row' => $row,
                        'start_time' => $start->format('H:i'),
                        'end_time' => $end->format('H:i')
                    ];
                }
            }
        }

        return response()->json([
            'available_slots' => $availableSlots
        ]);
    }


    public function bookingHistory(Request $request)
    {


        $car_maker = $request->car_maker;
        $car_model = $request->car_model;
        $car_number = $request->car_number;


        // Fetch booking history based on same car_number
        $history = Booking::where('car_number', $car_number)
            ->where('car_maker', $car_maker)
            ->where('car_model', $car_model)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($b) {
                return [
                    'services' => $b->services,
                    'date' => $b->booking_day . ' ' . $b->booking_time,
                    'amount' => $b->amount,
                    'status' => $b->status,
                ];
            });

        return response()->json([
            // history
            'history' => $history,
        ]);
    }


    public function import(Request $request)
    {


        $filePath = public_path('booking.csv');

        if (!file_exists($filePath)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        $file = fopen($filePath, 'r');
        do {
            $header = fgetcsv($file);
        } while ($header && count(array_filter($header)) === 0);

        /* Remove FIRST empty column */
        if ($header[0] === '') {
            array_shift($header);
        }

        DB::beginTransaction();

        try {

            while (($row = fgetcsv($file)) !== false) {

                // Skip completely empty rows
                if (count(array_filter($row)) === 0) {
                    continue;
                }

                // Remove FIRST empty column (same as header)
                if ($row[0] === '') {
                    array_shift($row);
                }

                // ✅ GUARANTEED SAME COUNT
                if (count($header) !== count($row)) {
                    continue; // or log error
                }

                $data = array_combine($header, $row);


                //   $data = array_combine($header, $row);


                /* ===============================
                   1️⃣ HANDLE MULTIPLE SERVICES
                =============================== */


                $serviceNames = explode(',', $data['service_names']);

                $serviceNames = array_map(
                    fn($name) => strtolower(trim($name)),
                    $serviceNames
                );

                $services = Service::whereIn(
                    DB::raw('LOWER(name)'),
                    $serviceNames
                )->get();

                // Skip row if any service is missing
                if ($services->count() !== count($serviceNames)) {
                    $serviceIds = [];
                } else {
                    $serviceIds = $services->pluck('id')->toArray();
                }



                /* ===============================
                   2️⃣ BOOKING DAY
                =============================== */

                // $day = BookingDay::firstOrCreate(
                //     ['date' => $data['selected_day']],
                //     ['status' => 'green']
                // );

                /* ===============================
                   3️⃣ TIME CALCULATION
                =============================== */

                // $startTime = $data['selected_time'];
                // $minutes   = (int) $data['min_time'];

                // [$hour, $minute] = explode(':', $startTime);

                // $endTime = Carbon::createFromTime($hour, $minute)
                //     ->addMinutes($minutes)
                //     ->format('H:i');

                /* ===============================
                   4️⃣ SLOT CONFLICT CHECK
                =============================== */

                // $conflict = BookingTimeSlot::where('booking_day_id', $day->id)
                //     ->where('slot_number', $data['booking_time_slot'])
                //     ->where(function ($q) use ($startTime, $endTime) {
                //         $q->where('start_time', '<=', $endTime)
                //           ->where('end_time', '>=', $startTime);
                //     })
                //     ->exists();

                // if ($conflict) {
                //     continue;
                // }

                /* ===============================
                   5️⃣ CREATE TIME SLOT
                =============================== */

                // $slot = BookingTimeSlot::create([
                //     'booking_day_id' => $day->id,
                //     'slot_number'    => $data['booking_time_slot'],
                //     'start_time'     => $startTime,
                //     'end_time'       => $endTime,
                //     'available'      => 0,
                // ]);

                /* ===============================
                   6️⃣ CREATE BOOKING
                =============================== */
                $booking = new Booking();

                $booking->car_model = $data['car_model'];
                $booking->car_maker = $data['car_maker'];
                $booking->car_number = $data['car_number'];
                $booking->car_size = $data['car_size'];
                $booking->full_name = $data['full_name'];
                $booking->phone = $data['phone'];
                $booking->email = $data['email'];

                $booking->booking_day = $this->safeDate($data['selected_day'] ?? null);
                $booking->booking_time = $this->safeTime($data['selected_time'] ?? null);

                $booking->booking_time_slot_id = null; // or $slot->id if created

                // If you are still storing service IDs as CSV string
                $booking->service_id = implode(',', $serviceIds);
                $booking->service_names = $data['service_names'] ?? '';

                $booking->amount = $data['amount'] ?? 0;
                $booking->total_time = $data['min_time'] ?? 0;
                $booking->notes = $data['notes'] ?? "";
                $booking->status = 'completed';

                $booking->save();

                /* ===============================
                   7️⃣ ATTACH SERVICES
                =============================== */

            }

            DB::commit();
            fclose($file);



            return back()->with('success', 'Bookings imported successfully!');

        } catch (\Throwable $e) {

            DB::rollBack();
            fclose($file);

            dd($e->getMessage());

            return back()->withErrors([
                'csv_file' => 'Import failed: ' . $e->getMessage()
            ]);
        }
    }

    private function safeDate($value)
    {
        try {
            return Carbon::createFromFormat('Y-m-d', trim($value))->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function safeTime($value)
    {
        try {
            return Carbon::createFromFormat('H:i', trim($value))->format('H:i');
        } catch (\Throwable $e) {
            return null;
        }
    }


}