<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WhatsappApiController;
use App\Models\Booking;
use App\Models\BookingDay;
use App\Models\BookingTimeSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function index(Request $request)
    {

        $bookings = Booking::query();
        if ($request->search) {
            $bookings = $bookings->where('full_name', 'like', '%' . $request->search . '%');
        }

        if ($request->status != null) {
            $bookings = $bookings->where('status', $request->status);
        }


        if ($request->date_range) {
            $date_range = explode('to', $request->date_range);
            // Convert dates from d-m-Y to Y-m-d
            $start_date = Carbon::createFromFormat('d-m-Y', trim($date_range[0]))->startOfDay();
            $end_date = Carbon::createFromFormat('d-m-Y', trim(isset($date_range[1]) ? $date_range[1] : $date_range[0]))->endOfDay();

            // Apply the filter
            $bookings = $bookings->whereBetween('booking_day', [$start_date, $end_date]);
        }



        $perPage = $request->get('perPage', 10); // Default to 10 if not set
        if ($perPage === 'all') {
            $bookings = $bookings
                ->orderBy('booking_day', 'desc')
                ->orderBy('booking_time', 'desc')
                ->get(); // Get all records
        } else {
            $perPage = (int) $perPage;
            $bookings = $bookings
                ->orderBy('booking_day', 'desc')
                ->orderBy('booking_time', 'desc')
                ->paginate($perPage);
        }

        return view('admin.booking', compact('bookings'));
    }

    public function calendar()
    {
        $events = Booking::select(
            'bookings.id',
            'bookings.booking_day as date',
            'bookings.booking_time',
            'bookings.booking_time_slot_id',
            'bookings.full_name',
            'bookings.status',
            'bookings.created_by',
            'bookings.service_id'
        )->get();

        // Append service names
        $events->transform(function ($event) {
            $ids = array_filter(explode(',', $event->service_id));
            $names = \App\Models\Service::whereIn('id', $ids)->pluck('name')->toArray();
            $event->service_name = implode(', ', $names);
            return $event;
        });


        return view('admin.calendar', compact('events'));
    }

    public function destroy(Booking $booking)
    {
        $time_slot_id = $booking->booking_time_slot_id;

        $booking->delete();
        BookingTimeSlot::where('id', $time_slot_id)->delete()??null;
        return back()->with('success', 'Booking deleted!');
    }

    public function updateStatus(Request $request)
    {

        $id = $request->booking_id;
        $booking = Booking::findOrFail($id);

        $booking->status = $request->status;
        $booking->save();

        // ✅ WhatsApp Notification (Twilio / UltraMsg)
        if ($request->status == 'confirmed') {

            // $day = BookingDay::where('date', $booking->booking_day)->first();

            // $day->timeslots()->where('time', $booking->booking_time)->update(['available' => 0, 'booked' => 1]);
            // $day->save();
            // $day->available_slots = $day->timeSlots()->count() - $day->timeslots()->where('available', 0)->count();
            // $day->total_slots = $day->timeSlots()->count();
            // $day->save();

        
            //  try {
            //     $whasapp = new WhatsappApiController();
            //     $whasapp->sendWhatsAppConfirmation($booking);


            // Mail::send('emails.booking_confirm', [
            //     'customer_name' => $booking->full_name,
            //     'booking_id' => $booking->id,
            //     'car_model' => $booking->car_maker . '/' . $booking->car_model,
            //     'service_name' => $booking->services,
            //     'date_time' => $booking->booking_day . ' ' . $booking->booking_time,
            //     'reschedule_link' => route('booking.reschedule', $booking->id),
            //     'cancel_link' => route('booking.cancel', $booking->id),
            // ], function ($message) use ($booking) {
            //     $message->to($booking->email)
            //         ->subject('Booking Confirmed – KeePer LABO Singapore');
            // });
            // } catch (\Throwable $th) {
            //     //throw $th;
            // }



        }

        return back()->with('success', 'Booking updated!');
    }




}
