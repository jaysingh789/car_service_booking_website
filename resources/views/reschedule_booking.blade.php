@extends('layouts.app')
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 ">
        <div class="section  mt-5 relative overflow-y-visible ">
            <div class="bg-white  rounded-2xl p-5 text-center  m-auto">

                <form class=" px-2 shadow-md bg-white rounded-md" id="booking-form"
                    action="{{ route('booking.reschedule.store', $booking->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <div class="w-full mx-auto">
                            <div class=" bg-white rounded-xl p-6 shadow-sm">
                                <!-- TOP BAR: Month Title + Prev/Next -->

                                 <div class="flex flex-row md:text-lg text-sm gap-2 my-2">
                                    <div class="font-semibold text-gray-800 md:text-lg text-sm">Previous Booking Time:</div>
                                    <div class="text-gray-600">{{ $booking->booking_day }} {{ $booking->booking_time }}
                                    </div>
                                </div>


                                <div class="flex justify-between items-center mb-4">
                                    <button id="cal-prev" type="button"
                                        class="px-3 py-1 border rounded md:text-base  text-xs">Prev</button>
                                    <h3 id="calendar-title" class="font-semibold  text-sm md:text-base ">
                                        {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}
                                    </h3>

                                    <button id="cal-next" type="button"
                                        class="px-3 py-1 border rounded  md:text-base  text-xs">Next</button>
                                </div>

                                <!-- ✅ HINT LEGEND (ALWAYS STATIC) -->
                                <div class="flex items-center gap-4 text-sm md:text-base  text-gray-600 mb-4 flex-wrap">
                                    <div class="flex items-center gap-2"><span
                                            class="w-3 h-3 rounded-full bg-green-500"></span> Open</div>
                                    <div class="flex items-center gap-2"><span
                                            class="w-3 h-3 rounded-full bg-red-500"></span> Close</div>
                                </div>

                                <!-- ✅ ONLY THIS PART IS AJAX-LOADED -->
                                <div id="calendar-wrapper">
                                    @include('components.calendar', [
                                        'calendarDays' => $calendarDays,
                                        'days' => $days,
                                    ])
                                </div>

                                <!-- ✅ TIME SLOT PICKER (STATIC, NEVER REPLACED) -->
                                <div id="time-slots-container" class="mt-6 hidden">
                                    <p class="font-semibold">
                                        Selected date: <span id="selected-date"></span>
                                    </p>

                                    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3" id="time-slots-wrapper">
                                        <!-- Filled by AJAX -->
                                    </div>

                                    <p id="time-error" class="text-red-500 text-sm md:text-base  mt-2 hidden">
                                        Please choose a time.
                                    </p>

                                    <input type="hidden" id="selected_time" name="selected_time">
                                    <input type="hidden" id="selected_day" name="selected_day">
                                    <input type="hidden" id="booking_time_slot" name="booking_time_slot">
                                    <input type="hidden" id="booking_id" name="booking_id" value="{{ $booking->id }}">
                                    <input type="hidden" id="min_time" name="min_time" value="{{ $booking->total_time??30 }}">

                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mt-4">
                        <div class="text-sm text-gray-700">
                            <b>Note:</b> You can only reschedule your booking before confirmed.
                        </div>
                    </div>

                    <div class="flex justify-end p-2 border-t border-border"> 
                      <a href="{{ route('booking.cancel', $booking->id) }}"
                                class="new-booking px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                                Booking details</a>

                      @if($booking->status != 'completed')
                        <button type="button" 
                            class="action-button block ms-1 rounded px-7 p-2 submit-reschedule md:text-base  text-xs">
                            {{ __('Reschedule') }} </button>
                      @endif
                    </div>
                  </form>
            </div>
        </div>
    </div>




    <style>

             .time-slot.disabled {
            opacity: 0.4;
            pointer-events: none;
            cursor: not-allowed !important;
        }
    </style>

    <script>
        let currentMonth = {{ $month }};
        let currentYear = {{ $year }};

        function loadCalendar(month, year) {
            $.get("{{ route('booking.calendar.ajax') }}", {
                month,
                year
            }, function(res) {
                $("#calendar-wrapper").html(res.html);
                $("#calendar-title").text(res.monthName);

                currentMonth = res.month;
                currentYear = res.year;

                attachCalendarClickEvents();
            });
        }

        $("#cal-next").click(function() {
            let next = moment(`${currentYear}-${currentMonth}-01`).add(1, 'month');
            loadCalendar(next.month() + 1, next.year());
        });

        $("#cal-prev").click(function() {
            let prev = moment(`${currentYear}-${currentMonth}-01`).subtract(1, 'month');
            loadCalendar(prev.month() + 1, prev.year());
        });

       function attachCalendarClickEvents() {

    $(".calendar-day").on("click", function () {

        $(".calendar-day").removeClass("ring-2 ring-blue-400");
        $(this).addClass("ring-2 ring-blue-400");

        let date = $(this).data("date");
        let service_minutes = $("#min_time").val();

        $("#selected-date").text(date);
        $("#selected_day").val(date);
        $("#time-slots-container").removeClass("hidden");

        $.ajax({
            url: "{{ route('predictSlots') }}",
            type: "POST",
            data: {
                date: date,
                service_minutes: service_minutes,
                _token: "{{ csrf_token() }}"
            },
            success: function (res) {

                let html = '';
                let slots = res.available_slots || [];

                if (slots.length === 0) {
                    html = `
                        <div class="col-span-3 text-sm md:text-base text-gray-600">
                            No available time slots.
                        </div>`;
                } else {

                    var checkSlotRowData = [];
                    slots.forEach(s => {


                         // current time in minutes
                                let now = new Date();
                                let currentMinutes = now.getHours() * 60 + now.getMinutes();
                                // let todayDate = now.toISOString().split('T')[0];
                                let todayDate = now.toLocaleDateString('en-CA'); 

                                let startTime = s.start_time; // "13:00"
                                let parts = startTime.split(':');

                                let slotMinutes = (parseInt(parts[0]) * 60) + parseInt(parts[
                                    1]);
                                let disabled = false;

                                if ((slotMinutes <= currentMinutes) && date == todayDate) {
                                    disabled = true;
                                }

                        // let disabled = s.remaining_capacity <= 0
                        //     ? "opacity-50 pointer-events-none"
                        //     : "";


                        if (checkSlotRowData.includes(s.start_time + '-' + s.end_time)) {
                            return; // skip this iteration
                        }

                        html += `
                        <div class="time-slot 
                            border rounded-lg px-4 py-3 text-center cursor-pointer  ${disabled ? 'disabled' : ''}"
                            data-time="${s.start_time}"
                            data-slot-id="${s.slot_row}">

                            <div class="font-medium">
                                ${s.start_time} - ${s.end_time}
                            </div>

                            
                        </div>`;

                        let temp = s.start_time + '-' + s.end_time;
                        checkSlotRowData.push(temp);
                    });
                }

                $("#time-slots-wrapper").html(html);

                $(".time-slot").on("click", function () {

                    $(".time-slot").removeClass("border-blue-500 bg-blue-50");
                    $(this).addClass("border-blue-500 bg-blue-50");

                    $("#selected_time").val($(this).data("time"));
                    $("#booking_time_slot").val($(this).data("slot-id"));

                    $("#time-error").addClass("hidden");
                });
            }
        });
    });
}


        attachCalendarClickEvents();
    </script>

    <script>

    
               

              $(".submit-reschedule").click(function() {
                    if (!$("#selected_time").val()) {
                        $("#time-error").removeClass("hidden");
                        $('html, body').animate({
                            scrollTop: $("#time-error").offset().top - 60
                        }, 200);
                       
                    } else {
                        $("#booking-form").submit();
                    }
                });

    </script>
@endsection
