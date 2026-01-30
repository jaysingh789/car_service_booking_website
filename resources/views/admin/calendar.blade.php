@extends('admin.layouts.app')

@section('content')



    <div class="main mx-auto p-4 w-full">
        <div class="section md:mt-8 mt-5 relative overflow-y-visible bg-white sm:rounded-lg ">
            <div class="flex justify-between p-4 py-8 flex-row">
                <div class="flex gap-5">
                    <h2 class="md:text-3xl text-xl text-start font-semibold heading text-gray-800">Calendar <span
                            class="text-logo-color-secondary opacity-90">view</span>
                    </h2>
                </div>
            </div>

            <div id="calendar-wrapper" class="calendar-scroll">

              <div id="calendar" class="p-4 py-8 w-full">
                </div>

              </div>


        </div>
    </div>


    {{-- Details modal --}}
    {{-- DETAILS MODAL --}}
    <div id="detailsModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">

        <div class="bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden animate-fadeIn max-h-[90vh] overflow-y-scroll">

            <!-- HEADER -->
            <div class="bg-red-600 text-white px-6 py-4 flex justify-between items-center">
                <h2 class="text-xl font-bold">Preview Request</h2>
                <button onclick="$('#detailsModal').addClass('hidden')" class="text-white text-2xl font-bold">×</button>
            </div>

            <input type="hidden" id="detailsSlotId" value="">

           

            <!-- BODY -->
            <div id="detailsContent" class="p-6 space-y-4"></div>

            <!-- FOOTER -->
            <div class="p-4 text-right">
                <button onclick="$('#detailsModal').addClass('hidden')"
                    class="px-4 py-2 rounded bg-gray-200 text-gray-700 hover:bg-gray-300">
                    Close
                </button>
            </div>

        </div>
    </div>



    <style>

        /* Mobile scroll */
@media (max-width: 768px) {
    .calendar-scroll {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    #calendar {
        min-width: 700px; /* Enables horizontal scroll */
    }
}

    </style>
    <style>
/* Make entire calendar box clickable */
.fc-daygrid-day-frame {
    cursor: pointer !important;
}
</style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css">

   
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    let calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
       initialView: window.innerWidth < 768 ? 'listWeek' : 'dayGridMonth',

    height: 'auto',
    contentHeight: 'auto',
    expandRows: true,

        headerToolbar: {
            left: 'prev,next',
            center: 'title',
            right: ''
        },

        navLinks: false,
        editable: false,
        selectable: false,

        // Add hover + pointer for the whole box
        dayCellDidMount: function(info) {
            info.el.style.cursor = "pointer";
        },

        // Click on date box
        dateClick: function (info) {
            let selectedDate = info.dateStr;
            window.location.href = "{{ route('admin.calendar') }}" + "?date=" + selectedDate;
        },

        // ⭐ CLICK ON EVENT CARD
    eventClick: function(info) {

    let eventId = info.event.id;

    // Correct way to read custom values
    let slotId = info.event.extendedProps.slot_id;

    console.log("Slot ID:", slotId);

    details(eventId);
},

        events: [
            @foreach ($events as $e)
            {
                id: '{{ $e->booking_time_slot_id }}',
                slot_id: '{{ $e->booking_time_slot_id }}',
                title: '{{ $e->full_name }} ({{ $e->booking_time }}) {{ $e->service_name ?? null }}',
                start: '{{ $e->date }}',
                color: '{{ $e->status == "confirmed" ? ($e->created_by=="admin" ? "#A3A300" : "#16a34a") : ($e->status == "cancelled" ? "#dc2626" : "#f59e0b") }}'
            },
            @endforeach
        ]
    });

    calendar.render();
});
</script>



<script>

                // click bar -> details
           function details(id) {
                // if ($(e.target).closest('.delete-slot-btn').length) return;

                $.get("{{ route('admin.calendar.slot.details') }}", {
                        id: id
                    })
                    .done(function(res) {

                        if (res.available) {
                            // slot empty → open edit modal
                            $('#editSlotModal').removeClass('hidden');
                            $('#edit_slot_row').val(res.slot);
                            $('#edit_start_time').val(res.start_time);
                            $('#edit_end_time').val(res.end_time);
                            $('#edit_slot_id').val(res.id);
                            $('#delete-slot-btn').data('id', res.id);
                            $('#edit_slot_status').val(res.available);



                            return;
                        }
                        let html = `
        <!-- BOOKING ID -->
        <div class="text-lg font-bold">#${res.booking_id}</div>

        <!-- BASIC INFO -->
        <div class="space-y-2 flex flex-col gap-21">


              <div class="flex flex-row text-sm gap-2">
                <div class="font-semibold text-gray-800 text-sm">Car Details:</div>
                <div class="font-medium flex items-center gap-1">
                    <span class="text-gray-600">${res.car_maker}/${res.car_model}</span>
                </div>
            </div>

              <div class="flex flex-row text-sm gap-2">
                        <div class="font-semibold text-gray-800 text-sm">Car Number:</div>
                        <div class="font-medium flex items-center gap-1">
                            <span class="text-gray-600">${res.car_number}</span>
                        </div>
             </div>


              <div class="flex flex-row text-sm gap-2">
                <div class="font-semibold text-gray-800 text-sm">Car Size:</div>
                <div class="font-medium flex items-center gap-1">
                    <span class="text-gray-600">${res.car_size}</span>
                </div>
            </div>


            <div class="flex flex-row text-sm gap-2">
                <div class="font-semibold text-gray-800 text-sm">Full Name:</div>
                <div class="font-medium flex items-center gap-1">
                    <span class="text-gray-600">${res.full_name}</span>
                </div>
            </div>

            <div class="flex flex-row text-sm gap-2">
                <div class="font-semibold text-gray-800 text-sm">Phone:</div>
                <div class="flex items-center gap-1 text-gray-600">
                    📞 ${res.phone}
                </div>
            </div>

            <div class="flex flex-row text-sm gap-2">
                <div class="font-semibold text-gray-800 text-sm">Email:</div>
                <div class="flex items-center gap-1 text-gray-600">
                    ✉️ ${res.email}
                </div>
            </div>

            <div class="flex flex-row text-sm gap-2">
                <div class="font-semibold text-gray-800 text-sm">Service:</div>
                <div class="text-gray-600">${res.services}</div>
            </div>

            <div class="flex flex-row text-sm gap-2">
                        <div class="font-semibold text-gray-800 text-sm">Booking Day:</div>
                        <div class="text-gray-600">${res.booking_day}</div>
                    </div>

                     <div class="flex flex-row text-sm gap-2">
                        <div class="font-semibold text-gray-800 text-sm">Start Time:</div>
                        <div class="text-gray-600">${res.start_time} </div>
                    </div>

                      <div class="flex flex-row text-sm gap-2">
                        <div class="font-semibold text-gray-800 text-sm">End Time:</div>
                        <div class="text-gray-600">${res.end_time} </div>
                    </div>

                      <div class="flex flex-row text-sm gap-2">
                        <div class="font-semibold text-gray-800 text-sm">Note by customer:</div>
                        <div class="text-gray-600">${res.customer_note??'None'} </div>
            </div>

              <div class="flex flex-row text-sm gap-2">
                        <div class="font-semibold text-gray-800 text-sm">Note by admin:</div>
                        <div class="text-gray-600">${res.admin_note??'None'} </div>
                    </div>

        </div>

        <!-- NOTE BOX -->
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mt-4 hidden">
            <div class="text-sm text-gray-700">
                <b>Note:</b> You can only edit your booking before submitting. 
                You can only cancel your slot during the first 24 hrs.
            </div>
        </div>

        <!-- HISTORY TITLE -->
        <div class="font-semibold text-lg mt-4">Customer Booking History</div>
    `;

                        if (res.history.length === 0) {
                            html += `<div class="text-gray-500">No previous bookings</div>`;
                        } else {
                            res.history.forEach(h => {
                                html += `
                <div class="border p-4 rounded-xl shadow-sm flex justify-between items-center mt-2">

                    <div>
                        <div class="font-medium text-gray-900">${h.services}</div>
                        <div class="text-xs text-gray-500">${h.date}</div>
                    </div>

                    <div class="text-gray-700 font-semibold">
                        $${h.amount}
                    </div>

                    <div class="text-green-600 font-semibold">
                        ${h.status}
                    </div>

                </div>
            `;
                            });
                        }

                        $('#detailsContent')
                            .data("slot-id", res.slot_id)
                            .data("booking-id", res.booking_id)
                            .html(html);

                        $('#detailsModal').removeClass('hidden');


                    })
                    .fail(function() {
                        // toast('Failed to load details', 'error');
                    });




            }
</script>


@endsection