@extends('layouts.app')
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 min-h-[65vh] ">
        <div class="section  pt-5 relative overflow-y-visible ">
            <div class="bg-white shadow-lg rounded-2xl p-10 text-center max-w-3xl m-auto">
                <div class="flex justify-center mb-4">
                    <div
                        class="h-20 w-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>


                <h1 class="text-2xl font-bold text-gray-800 mb-2">Booking Rescheduled </h1>
                <p class="text-gray-600 mb-6">
                    Thank you for your request! Our team will contact you shortly.
                </p>
  
                {{-- <div class="font-semibold text-lg mt-4">Customer Booking History</div> --}}

                {{-- 
                @foreach ($history as $data)
                    <div class="border p-4 rounded-xl shadow-sm flex justify-between items-center mt-2">

                        <div>
                            <div class="font-medium text-gray-900">{{ $data->services }}</div>
                            <div class="text-xs text-gray-500">{{ $data->booking_day }} {{ $data->booking_time }}</div>
                        </div>

                        <div class="text-gray-700 font-semibold">
                            ${{ $data->amount }}
                        </div>

                        @if ($data->status == 'rejected' || $data->status == 'cancelled')
                            <div class="text-red-600 font-semibold">
                                {{ $data->status }}
                            </div>
                        @elseif($data->status == 'pending')
                            <div class="text-yellow-600 font-semibold">
                                {{ $data->status }}
                            </div>
                        @elseif ($data->status == 'completed' || $data->status == 'confirmed')
                            <div class="text-green-600 font-semibold">
                                {{ $data->status }}
                            </div>
                        @endif
                    </div>
                @endforeach --}}

                <div class="flex justify-center gap-2">
                     <a href="{{ route('booking.cancel', $booking->id) }}"
                           class="bg-red-600 text-white px-6 py-2 mt-5 rounded-md hover:bg-red-700 transition inline-block">
                            Cancel booking
                     </a>
                      <a href="{{ route('booking.reschedule',  $booking->id) }}"
                           class="bg-indigo-600 text-white px-6 py-2 mt-5 rounded-md hover:bg-indigo-700 transition inline-block">
                            Reschedule booking again
                     </a>
                      <a href="{{ route('booking') }}"
                           class="bg-green-600 text-white px-6 py-2 mt-5 rounded-md hover:bg-green-700 transition inline-block">
                             New Booking
                     </a>
                </div>

              
            </div>
        </div>
    </div>
@endsection
