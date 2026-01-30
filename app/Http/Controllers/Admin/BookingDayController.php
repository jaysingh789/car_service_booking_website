<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\BookingDay;
use App\Models\BookingTimeSlot;
use Carbon\Carbon;
use DB,Validator;

class BookingDayController extends Controller
{
    public function index()
    {
        $days = BookingDay::orderBy('date','desc')->paginate(20);
        return view('admin.booking_days.index', compact('days'));
    }

    public function create()
    {
        return view('admin.booking_days.create');
    }

    public function edit()
    { 
        return view('admin.booking_days.edit');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date|unique:booking_days,date',
            'status' => 'required|in:blue,green,yellow,red',
            'available_slots' => 'nullable|integer|min:0',
            'timeslots' => 'nullable|array',
            'timeslots.*' => 'nullable|date_format:H:i',
        ]);

        $day = BookingDay::create([
            'date' => $data['date'],
            'status' => $data['status'],
            'available_slots' => $data['available_slots'] ?? 0,
        ]);

        if (!empty($data['timeslots'])) {
            foreach ($data['timeslots'] as $t) {
                if($t) {
                    BookingTimeSlot::create([
                        'booking_day_id' => $day->id,
                        'time' => $t,
                        'available' => 1,
                    ]);
                }
            }
        }

        return redirect()->route('admin.booking_days.index')->with('success','Booking day created.');
    }

    // Basic delete (also removes slots due to cascade)
    public function destroy(BookingDay $booking_day)
    {
        $booking_day->delete();
        return back()->with('success','Deleted');
    }

public function calendar(Request $request)
{
    // selected date or default today
    $dateString = $request->date ?? date('Y-m-d');

    // always parse into Carbon
    $date = Carbon::parse($dateString);

    // convert to string (Blade needs this!)
    $dateFormatted = $date->format('Y-m-d');

    // find booking day
    $data = BookingDay::where('date', $dateFormatted)->first();

    if (!$data) {
        // if no record, still return empty slots
        $slotsByRow = [
            1 => collect([]),
            2 => collect([]),
            3 => collect([]),
            4 => collect([]),
            5 => collect([]),
        ];

        return view('admin.booking_days.calendar', compact('dateFormatted', 'slotsByRow','date','data'));
    }

    // get slots
    $slots = BookingTimeSlot::where('booking_day_id', $data->id)
                ->orderBy('slot_number')
                ->orderBy('start_time')
                ->get();

    // group to 5 rows
    $slotsByRow = [];
    for ($i = 1; $i <= 5; $i++) {
        $slotsByRow[$i] = $slots->where('slot_number', $i)->values();
    }


  
    return view(
        'admin.booking_days.calendar',
        [
            'date'        => $dateFormatted, // Blade will now receive clean "2025-11-20"
            'slotsByRow'  => $slotsByRow,
            'data'        => $data,
        ]
    );
}
public function slotDetails(Request $request)
{
    $slotId = $request->id;

    $slot = BookingTimeSlot::with(['booking','day'])
        ->find($slotId);

    if (!$slot) {
        return response()->json(['error' => 'Slot not found'], 404);
    }

    $booking = $slot->booking; // relation must be booking() in model

    // If slot is empty (not booked)
    if (!$booking) {
        return response()->json([
            'id'         => $slot->id,
            'slot'       => $slot->slot_number,
            'start_time' => $slot->start_time,
            'end_time'   => $slot->end_time,
            'available'     => $slot->available?1:0,
            'booking_id'=> $booking->id??null,
            'admin_note'       => $slot->note,
        ]);
    }

    // Fetch booking history based on same car_number
    $history = Booking::where('car_number', $booking->car_number)
    ->where('car_maker', $booking->car_maker)
    ->where('car_model', $booking->car_model)
                ->where('id', '!=', $booking->id)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($b) {
                    return [
                        'services' => $b->services,
                        'date'    => $b->booking_day . ' ' . $b->booking_time,
                        'amount'  => $b->amount,
                        'status'  => $b->status,
                    ];
                });

    return response()->json([
        'slot_id'     => $slot->id,
        'slot'        => $slot->slot_number,
        'start_time'  => $slot->start_time,
        'end_time'    => $slot->end_time,
        'available'      => 0,
        'booking'     => $slot->booking,
        'admin_note'        => $slot->note,

        // booking details
        'booking_id'  => $booking->id,
        'car_number'  => $booking->car_number,
        'car_maker' => $booking->car_maker  ,
        'car_model' => $booking->car_model  ,
        'car_size' => $booking->car_size  ,
        'full_name'   => $booking->full_name,
        'phone'       => $booking->phone,
        'email'       => $booking->email,
        'services'     => $booking->services,
        'booking_day' => $booking->booking_day,
        'booking_time' => $booking->booking_time,
        'customer_note'        => $booking->notes,
        'status'      => $booking->status,

        // history
        'history'     => $history,
    ]);
}

/**
 * Add a single slot (row = slot_number, horizontal time).
 * Accepts either end_time or duration (minutes).
 */
public function addSlot(Request $request)
{
    $data = $request->only(['date', 'slot', 'start_time', 'end_time', 'duration','note']);

    $validator = Validator::make($data, [
        'date' => 'required|date',
        'slot' => 'required|integer|min:1|max:5',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'nullable|date_format:H:i',
        'duration' => 'nullable|integer|min:1',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 422);
    }

    $date = Carbon::parse($data['date'])->format('Y-m-d');
    $slotNumber = intval($data['slot']);
    $startTime = $data['start_time'];

    if (!empty($data['end_time'])) {
        $endTime = $data['end_time'];
    } elseif (!empty($data['duration'])) {
        $minutes = intval($data['duration']);
        $parts = explode(':', $startTime);
        $base = Carbon::createFromTime(intval($parts[0]), intval($parts[1]), 0);
        $endTime = $base->copy()->addMinutes($minutes)->format('H:i');
    } else {
        // default 60 minutes
        $parts = explode(':', $startTime);
        $base = Carbon::createFromTime(intval($parts[0]), intval($parts[1]), 0);
        $endTime = $base->copy()->addHour()->format('H:i');
    }



    // create day if missing
    $day = BookingDay::firstOrCreate(['date' => $date], ['status' => 'green']);

    // overlap check (same day, same row)
    $overlap = BookingTimeSlot::where('booking_day_id', $day->id)
        ->where('slot_number', $slotNumber)
        ->where(function($q) use ($startTime, $endTime) {
            $q->whereBetween('start_time', [$startTime, $endTime])
              ->orWhereBetween('end_time', [$startTime, $endTime])
              ->orWhere(function($inner) use ($startTime, $endTime) {
                  $inner->where('start_time', '<=', $startTime)
                        ->where('end_time', '>=', $endTime);
              });
        })->exists();

    if ($overlap) {
        return response()->json(['error' => 'Slot overlaps with existing one in same row'], 409);
    }

    $slot = BookingTimeSlot::create([
        'booking_day_id' => $day->id,
        'slot_number' => $slotNumber,
        'start_time' => $startTime,
        'end_time' => $endTime,
        'available' => 0,
        'note' => $request->note ?? '',
    ]);

    $this->refreshDayCounts($day);

    return response()->json(['success' => true, 'slot_id' => $slot->id]);
}



public function editSlot(Request $request)
{
    $data = $request->only(['date', 'slot', 'start_time', 'end_time', 'id','status','note']);

    $validator = Validator::make($data, [
        'date' => 'required|date',
        'slot' => 'required|integer|min:1|max:5',
        // 'start_time' => 'required|date_format:H:i',
        // 'end_time' => 'nullable|date_format:H:i',
        'id' => 'required|integer',
        // 'status' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 422);
    }

    $date = Carbon::parse($data['date'])->format('Y-m-d');
    $slotNumber = intval($data['slot']);
    $startTime = $data['start_time'];
    $endTime = $data['end_time'];

    $slot = BookingTimeSlot::find($data['id']);

    if (!$slot) {
        return response()->json(['error' => 'Slot not found'], 404);
    }


     // overlap check (same day, same row)
    $overlap = BookingTimeSlot::where('id', '!=', $slot->id)->where('booking_day_id', $slot->booking_day_id)
        ->where('slot_number', $slotNumber)
        ->where(function($q) use ($startTime, $endTime) {
            $q->whereBetween('start_time', [$startTime, $endTime])
              ->orWhereBetween('end_time', [$startTime, $endTime])
              ->orWhere(function($inner) use ($startTime, $endTime) {
                  $inner->where('start_time', '<=', $startTime)
                        ->where('end_time', '>=', $endTime);
              });
        })->exists();

    if ($overlap) {
        return response()->json(['error' => 'Slot overlaps with existing one in same row'], 200);
    }

    $slot->start_time = $startTime;
    $slot->end_time = $endTime;
    $slot->slot_number = $slotNumber;
    $slot->note = $data['note']??$slot->note;
    // $slot->available = $data['status']; 
     $slot->available =0 ;
    $slot->save();

        //find the booking of that slot 
    $booking = Booking::where('booking_time_slot_id', $slot->id)->first();
    if($booking){
        $booking->booking_time = $startTime;
        $booking->save();
    }


    return response()->json(['success' => true, 'slot_id' => $slot->id]);
}

public function updateNote(Request $request)
{
    $data = $request->only(['id', 'note']);

    $validator = Validator::make($data, [
        'id' => 'required|integer',
        'note' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 422);
    }

    $slot = BookingTimeSlot::find($data['id']);

    if (!$slot) {
        return response()->json(['error' => 'Slot not found'], 404);
    }

    $slot->note = $data['note'];
    $slot->save();

    return response()->json(['success' => true]);
}


public function deleteSlot(Request $request)
{
    $slot = BookingTimeSlot::find($request->id);

    if (!$slot) {
        return response()->json(['error' => 'Slot not found'], 404);
    }

    $day = $slot->day;
    $slot->delete();
    $this->refreshDayCounts($day);

    return response()->json(['success' => true]);
}

/**
 * Move slot (drag/resize). Date must remain same.
 * Expected: id, slot (new row), start_time, end_time, date (optional)
 */
public function moveSlot(Request $request)
{
    $data = $request->only(['id','slot','start_time','end_time','date']);

    $validator = Validator::make($data, [
        'id' => 'required|integer',
        'slot' => 'required|integer|min:1|max:5',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
        'date' => 'nullable|date',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 422);
    }

    $slot = BookingTimeSlot::with('day')->find($data['id']);
    if (!$slot) return response()->json(['error'=>'Slot not found'], 404);

   
    if (!empty($data['date'])) {
        $provided = Carbon::parse($data['date'])->format('Y-m-d');
        $slotDate = Carbon::parse($slot->day->date)->format('Y-m-d');
        if ($provided !== $slotDate) {
            return response()->json(['error' => 'Changing date is not allowed via move.'], 422);
        }
    }

    $day = $slot->day;
    $newSlotNumber = intval($data['slot']);
    $newStart = $data['start_time'];
    $newEnd = $data['end_time'];

    // overlap check excluding this slot
    $exists = BookingTimeSlot::where('booking_day_id', $day->id)
        ->where('slot_number', $newSlotNumber)
        ->where('id', '!=', $slot->id)
        ->where(function($q) use ($newStart, $newEnd) {
            $q->whereBetween('start_time', [$newStart, $newEnd])
              ->orWhereBetween('end_time', [$newStart, $newEnd])
              ->orWhere(function($inner) use ($newStart, $newEnd) {
                  $inner->where('start_time', '<=', $newStart)
                        ->where('end_time', '>=', $newEnd);
              });
        })->exists();

    if ($exists) {
        return response()->json(['error' => 'Slot would overlap with existing slot in that row.'], 409);
    }

    // update
    $slot->start_time = $newStart;
    $slot->end_time = $newEnd;
    $slot->slot_number = $newSlotNumber;
    $slot->save();


    //find the booking of that slot 
    $booking = Booking::where('booking_time_slot_id', $slot->id)->first();
    if($booking){
        $booking->booking_time = $newStart;
        $booking->save();
    }

    $this->refreshDayCounts($day);

    return response()->json(['success' => true]);
}

/**
 * Create recurring slots between start_date and end_date (pattern daily/weekly).
 * Accepts start_date,end_date,slot,start_time,end_time,pattern (daily|weekly),occurrences(optional)
 */

/**
 * Recalculate day totals.
 */
private function refreshDayCounts(BookingDay $day)
{
    $total = $day->timeSlots()->count();
    $bookedCount = $day->timeSlots()->where('available', 0)->count();
    $day->total_slots = $total;
    $day->available_slots = max(0, $total - $bookedCount);
    $day->save();
}


public function checkSlotTime(Request $request)
{
    $slot = BookingTimeSlot::find($request->slot_id);

    if (!$slot) {
        return response()->json(['error' => true]);
    }

    $now = now();
    $slotEnd = Carbon::parse($slot->end_time);

    return response()->json([
        'need_confirmation' => $now->lt($slotEnd)
    ]);
}

public function completeOnly(Request $request)
{
    $booking = Booking::find($request->booking_id);
    $booking->status = "completed";
    $booking->save();

    return response()->json(['success' => true]);
}

public function completeWithRemaining(Request $request)
{
    DB::transaction(function () use ($request) {

        $slot = BookingTimeSlot::findOrFail($request->slot_id);
        $booking = Booking::findOrFail($request->booking_id);

        $now = now();
        $date = date('Y-m-d');
        $originalEnd = Carbon::parse($date . ' ' . $slot->end_time);

        // 1. Mark booking as completed
        $booking->status = 'completed';
        // $booking->completed_at = $now;
        $booking->save();

        // 2. If booking finished early
        if ($now->lt($originalEnd)) {

            // a) Update current slot end time to now
            $slot->end_time = $now->format('H:i:s');
            $slot->save();

        }
    });

    return response()->json(['success' => true]);
}


public function dayOff($date)
{
    $date = Carbon::parse($date)->format('Y-m-d');

    // create or update day
    $day = BookingDay::updateOrCreate(
        ['date' => $date],
        ['status' => 'red', 'available_slots' => 0]
    );

    // delete all slots for that day
    // BookingTimeSlot::where('booking_day_id', $day->id)->delete();

    return redirect()->back()->with('success','Day marked as off.');


}

public function dayOpen($date)
{


    $date = Carbon::parse($date)->format('Y-m-d');

    // create or update day
    $day = BookingDay::updateOrCreate(
        ['date' => $date],
        ['status' => 'green', 'available_slots' => 0]
    );

    return redirect()->back()->with('success','Day marked as open.');
}

}
