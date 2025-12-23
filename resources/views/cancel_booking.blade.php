@extends('layouts.app')
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 ">
        <div class="section mt-5 relative overflow-y-visible ">
            <div class="bg-white rounded-2xl md:p-10 p-2 text-center max-w-6xl m-auto">

                <div class="bg-white w-full max-w-7xl rounded-xl shadow-2xl overflow-hidden animate-fadeIn">
                    <!-- HEADER -->
                    <div class="bg-red-600 text-white px-6 py-4 flex justify-between items-center">
                        <h2 class="text-xl font-bold">Booking details</h2>
                    </div>

                    <input type="hidden" id="detailsSlotId" value="">

                    <div class="flex justify-center flex-col">

                        <!-- BODY -->
                        <div id="detailsContent" class="p-6 space-y-4">
                            
                            <!-- BASIC INFO -->
                            <div class=" grid md:grid-cols-2 grid-cols-1 gap-2">

                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Booking ID:</div>
                                    <div class="font-medium flex items-center gap-1">
                                        <span class="text-gray-600">#{{ $booking->id }}</span>
                                    </div>
                                </div>

                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Status:</div>
                                    <div class="font-medium flex items-center gap-1">
                                        <span class="text-gray-600">{{ $booking->status }}</span>
                                    </div>
                                </div>

                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Car Details:</div>
                                    <div class="font-medium flex items-center gap-1">
                                        <span
                                            class="text-gray-600">{{ $booking->car_maker }}/{{ $booking->car_model }}/{{ $booking->car_size }}/{{ $booking->car_number }}</span>
                                    </div>
                                </div>

                                 
                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Full Name:</div>
                                    <div class="font-medium flex items-center gap-1">
                                        <span class="text-gray-600">{{ $booking->full_name }}</span>
                                    </div>
                                </div>

                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Phone:</div>
                                    <div class="flex items-center gap-1 text-gray-600">
                                        📞 {{ $booking->phone }}
                                    </div>
                                </div>

                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Email:</div>
                                    <div class="flex items-center gap-1 text-gray-600">
                                        ✉️ {{ $booking->email }}
                                    </div>
                                </div>

                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Service:</div>
                                    <div class="text-gray-600">{{ $booking->services }}</div>
                                </div>

                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Booking Time:</div>
                                    <div class="text-gray-600">{{ $booking->booking_day }} {{ $booking->booking_time }}
                                    </div>
                                </div>

                                <div class="flex flex-row md:text-lg text-sm gap-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Estimate:</div>
                                    <div class="text-gray-600">${{ $booking->amount }}</div>
                                </div>


                                <div class="flex flex-row md:text-lg text-sm gap-2 col-span-full">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Notes:</div>
                                    <div class="text-gray-600">{{ $booking->notes }}</div>
                                </div>


                            </div>

                            <!-- NOTE BOX -->
                            <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mt-4">
                                <div class="text-sm text-gray-700">
                                    <b>Note:</b> You can only cancel and reschedule the booking if status is pending or
                                    confirmed.
                                </div>
                            </div>
                        </div>

                        <!-- FOOTER -->
                        <div class="p-4  flex justify-end gap-2 flex-wrap ">
                            @if ($booking->status != 'cancelled' && $booking->status != 'completed')
                                <button id="{{ $booking->id }}"
                                    class="cancel-booking px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Cancel
                                    Booking</button>
                                <a href="{{ route('booking.reschedule', $booking->id) }}"
                                    class="reschedule-booking px-4 py-2 rounded bg-yellow-500 text-white hover:bg-yellow-600">Reschedule
                                    Booking</a>
                            @endif
                            <a href="{{ route('booking') }}"
                                class="new-booking px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">New
                                Booking</a>
                        </div>

                    </div>

                </div>
            </div>
        </div>




    <!-- Delete Confirmation Modal -->
    <div class="cancel-modal fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
            <!-- Modal Header -->
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Confirm cancellation</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i> <!-- Close Icon -->
                </button>
            </div>
            <!-- Modal Body -->
            <div class="mt-4 text-gray-600">
                <p>Are you sure you want to cancel this booking? This action cannot be undone.</p>
            </div>
            <!-- Modal Footer -->
            <div class="mt-6 flex justify-end gap-4">
                <button class="cancel-btn bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
                    Cancel
                </button>
                <form id="cancel-form" method="POST" action="" class="inline-block">
                    @csrf
                    <button type="submit" class="confirm-btn bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Confirm
                    </button>
                </form>
            </div>
        </div>
    </div>




         <script>
        // Open the modal when "Delete" button is clicked
        $('.cancel-booking').on('click', function (e) {
            e.preventDefault();
            var id = $(this).attr('id');
            // Update the action attribute of the delete form
            var url = "{{ route('booking.cancel.store', ':data') }}";
            url = url.replace(':data', id);
            $('#cancel-form').attr('action', url);
            $('.cancel-modal').removeClass('hidden'); // Show modal
        });
        // Close the modal when "Cancel" or close icon is clicked
        $('.close-modal, .cancel-btn').on('click', function () {
            $('.cancel-modal').addClass('hidden'); // Hide modal
        });
        // Optional: Close modal when clicking outside of the modal content
        $('.cancel-modal').on('click', function (e) {
            if ($(e.target).is('.cancel-modal')) {
                $('.cancel-modal').addClass('hidden');
            }
        });

        </script>


    @endsection
