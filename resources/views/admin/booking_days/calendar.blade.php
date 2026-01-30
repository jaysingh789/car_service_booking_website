{{-- resources/views/admin/calendar/day-board-horizontal.blade.php --}}
@extends('admin.layouts.app')

@section('content')
    @php
        use Carbon\Carbon;

        $date = $date ?? now()->format('Y-m-d');
        // timeline range (you can change these defaults)
        $startHour = $startHour ?? 9; // 09:00
        $endHour = $endHour ?? 21; // 21:00
        $minutesPerStepDefault = 15; // default snapping (user adjustable)
        $pixelsPerMinute = 1.5; // visual scale: 1.5px per minute (tweakable)
        $totalMinutes = ($endHour - $startHour) * 60;
        $boardWidth = round($totalMinutes * $pixelsPerMinute); // px
        // $slotsByRow expected: array keyed 1..5 containing arrays of slot objects (id,start_time,end_time,duration,booked,capacity,customer_name,is_available)
        $slotsByRow = $slotsByRow ?? array_fill(1, 5, []);
    @endphp

    <div class="p-4">
        <div class="bg-white rounded-xl shadow p-4">

            <div class="flex justify-between items-center mb-4 p-0 py-8 flex-wrap gap-2">
                <h2 class="md:text-3xl text-xl text-start font-semibold heading text-gray-800">
                    Manage — <span
                        class="text-logo-color-secondary opacity-90">{{ Carbon::parse($date)->format('l, F j, Y') }}</span>
                </h2>

                <div class="flex gap-2">
                    @php
                        // Parse the passed $date variable to ensure it is a Carbon object
                        // Use subDay() and addDay() instead of Month
                        $prev = Carbon::parse($date)->subDay()->format('Y-m-d');
                        $next = Carbon::parse($date)->addDay()->format('Y-m-d');
                    @endphp

                    <button id="openDatepicker" class="px-3 py-1 bg-blue-500 text-white rounded">
                        Select Date
                    </button>
                    <input type="text" id="calendarPicker" class="hidden">

                    {{-- Pass the single 'date' parameter --}}
                    <a href="{{ route('admin.calendar', ['date' => $prev]) }}" class="px-3 py-1 bg-gray-200  rounded">←
                        Prev</a>

                    <a href="{{ route('admin.calendar', ['date' => $next]) }}" class="px-3 py-1 bg-gray-200 rounded">Next
                        →</a>
                </div>
            </div>


            <div class="flex items-center justify-between gap-4 mb-4">


                <div>
                    <div class="text-sm text-gray-500 mt-1">

                        Booked: <span
                            id="bookedSlots">{{ collect($slotsByRow)->flatten(1)->filter(fn($s) => (!$s->available ?? 0) > 0)->count() }}</span>

                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <div class="hidden">
                        <label class="text-sm">Snap</label>
                        <select id="snapStep" class="border px-2 py-1 rounded text-sm">
                            <option value="5">5 min</option>
                            <option value="10">10 min</option>
                            <option value="15" selected>15 min</option>
                            <option value="30">30 min</option>
                            <option value="60">60 min</option>
                        </select>
                    </div>


                    <a href="{{ route('booking',['created_by' => 'admin']) }}" class="action-button px-2 py-1 rounded-md" target="_blank">
                        New booking</a>
                    @if ($data)
                        <a href="{{ $data->status == 'green' ? route('admin.calendar.dayoff', ['date' => $date]) : route('admin.calendar.dayopen', ['date' => $date]) }}"
                            class="{{ $data->status == 'green' ? 'bg-red-600' : 'bg-green-600' }} text-white px-3 py-1 rounded">{{ $data->status == 'green' ? 'Make day off' : 'Make day open' }}</a>
                    @else
                        <a href="{{ route('admin.calendar.dayopen', ['date' => $date]) }}"
                            class="bg-red-600 text-white px-3 py-1 rounded">Make day off</a>
                    @endif
                    
                    <button id="openAddSlot" class="bg-gray-600 text-white px-3 py-1 rounded">+ block Slot</button>
                </div>
            </div>

            {{-- timeline container --}}
            <div class="overflow-auto border rounded-lg">
                {{-- Timeline header (time ruler) --}}
                <div class="flex items-center bg-gray-50 border-b" style="min-width:120px;">
                    <div class="px-3 py-2 w-32 text-sm font-medium">Slot \ Time</div>
                    <div class="relative" style="min-width:{{ $boardWidth }}px;">
                        {{-- draw tick labels --}}
                        @for ($m = 0; $m <= $totalMinutes; $m += 60)
                            @php
                                $left = round($m * $pixelsPerMinute);
                                $label = sprintf('%02d:00', $startHour + intval($m / 60));
                            @endphp
                            <div style="position:absolute; left:{{ $left }}px; top:0; transform:translateX(-50%);"
                                class="text-xs text-gray-600">{{ $label }}</div>
                        @endfor
                    </div>
                </div>

                {{-- rows: slot 1..5 --}}
                <div>
                    @for ($row = 1; $row <= 5; $row++)
                        <div class="{{ $data ? ($data->status == 'green' ? '' : 'bg-red-50') : 'bg-white' }} flex items-stretch border-b slot-row"
                            data-row="{{ $row }}" style="height:84px;">
                            {{-- row label --}}
                            <div class="w-32 px-3 py-3 bg-gray-50 border-r flex items-center">
                                <div class="text-sm font-medium">Slot {{ $row }}</div>
                            </div>

                            {{-- timeline area for this row --}}
                            <div class="relative timeline-row flex-1 overflow-visible"
                                style="min-width:{{ $boardWidth }}px; height:100%;">
                                {{-- grid background and minute ticks (generated by JS for performance) --}}
                                <div class="absolute inset-0 grid-overlay"></div>

                                {{-- render each slot as horizontal bar --}}
                                @foreach ($slotsByRow[$row] ?? [] as $slot)
                                    @php
                                        $slotStart = Carbon::parse("$date $slot->start_time");
                                        $slotEnd = Carbon::parse("$date $slot->end_time");

                                        $base = Carbon::createFromFormat(
                                            'Y-m-d H:i',
                                            "$date " . sprintf('%02d:00', $startHour),
                                        );

                                        // FIXED
                                        $startMin = $base->diffInMinutes($slotStart, false);
                                        if ($startMin < 0) {
                                            $startMin = 0;
                                        }

                                        $dur = max(15, $slotStart->diffInMinutes($slotEnd));

                                        $leftPx = round($startMin * $pixelsPerMinute);
                                        $widthPx = max(24, round($dur * $pixelsPerMinute));

                                        if (!$slot->available) {
                                            $barClass = 'bg-blue-400 text-white';
                                        }
                                        if ($slot->booking && $slot->booking->status == 'completed') {
                                            $barClass = 'bg-green-200 text-gray-900';
                                        }

                                        if (!$slot->booking && !$slot->available) {
                                            $barClass = 'bg-gray-600 text-white';
                                        }
                                    @endphp

                                    {{-- {{ (!$slot->available && $slot->booking) ? 'booked' : '' }} --}}
                                    <div class="{{ $slot->booking && $slot->booking->status == 'completed' ? 'booked' : '' }}  slot-bar border border-white  !absolute rounded shadow cursor-move {{ $barClass }} "
                                        data-id="{{ $slot->id }}" data-start="{{ $slot->start_time }}"
                                        data-end="{{ $slot->end_time }}" data-duration="{{ $dur }}"
                                        data-row="{{ $row }}"
                                        style="left: {{ $leftPx }}px; top: 12px; height: 60px; width: {{ $widthPx }}px; display:flex; align-items:center; padding:8px;">
                                        <div class="flex-1 text-xs">
                                            <div class="font-semibold truncate">
                                                {{ date('H:i', strtotime($slot->start_time)) }} -
                                                {{ date('H:i', strtotime($slot->end_time)) }}
                                            </div>
                                            <div class="truncate">
                                                {{ $slot->booking ? $slot->booking->full_name . '/' . $slot->booking->services : 'Blocked' }}
                                            </div>
                                        </div>
                                        {{-- <div class="px-2">
                                            <button class="delete-slot-btn text-xs bg-white/20 px-2 py-1 rounded"
                                                data-id="{{ $slot->id }}">Delete</button>
                                        </div> --}}
                                        <div class="resize-handle"></div>

                                    </div>
                                @endforeach

                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>


    {{-- Details modal --}}
    {{-- DETAILS MODAL --}}
    <div id="detailsModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">

        <div
            class="bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden animate-fadeIn max-h-[90vh] overflow-y-scroll">
            <!-- HEADER -->
            <div class="bg-red-600 text-white px-6 py-4 flex justify-between items-center">
                <h2 class="text-xl font-bold">Preview Request</h2>
                <button onclick="$('#detailsModal').addClass('hidden')" class="text-white text-2xl font-bold">×</button>
            </div>

            <input type="hidden" id="detailsSlotId" value="">



              <div class="flex justify-center gap-1">
                        <button type="button" class="bg-red-500 p-2 rounded-md text-sm text-white mt-1 delete-booking"> Delete booking</button>
                         <a type="button" target="_blank" class="bg-blue-500 p-2 rounded-md text-sm text-white mt-1 reschedule-booking"> Reschedule booking</a>
               </div>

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

    <!-- TAILWIND CONFIRM MODAL -->
    <div id="confirmModal" class="fixed inset-0 bg-black/50 z-50 hidden justify-center items-center">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 relative">

            <!-- CLOSE ICON -->
            <button id="confirmClose" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl font-bold">
                ×
            </button>

            <h2 class="text-xl font-semibold text-gray-800 mt-2">
                Job Finishing Early
            </h2>

            <p class="text-gray-600 mt-2">
                This job is finishing before the slot end time.<br>
                Do you want to create a remaining time slot?
            </p>

            <div class="flex justify-end gap-3 pt-5">
                <button id="confirmNo" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-gray-700 text-sm">
                    No, just complete
                </button>

                <button id="confirmYes" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">
                    Yes, create remaining slot
                </button>
            </div>

        </div>
    </div>



    {{-- Add Slot Modal --}}
    <div id="addSlotModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white w-full max-w-full md:max-w-md rounded-xl shadow-2xl overflow-hidden animate-fadeIn">
            <div class="bg-red-500 text-white py-4 px-6 text-center">
                <h2 class="text-2xl font-semibold tracking-wide">Add Slot —
                    {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}
                </h2>
            </div>

            <div class="flex flex-col gap-4 text-sm p-4">
                <label class="text-lg text-gray-700">Row:
                    <select id="add_slot_row" class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm">
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">Slot {{ $i }}</option>
                        @endfor
                    </select>
                </label>

                <label class="text-lg text-gray-700">Start time: <input id="add_start_time" type="time"
                        value="{{ sprintf('%02d:00', $startHour) }}"
                        class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm"></label>
                <label class="text-lg text-gray-700">Duration (minutes): <input id="add_duration" type="number"
                        value="60" min="5" step="5"
                        class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm"></label>

                <label class="text-lg text-gray-700">Note: 
                    <textarea id="add_note" name="note" type="text"
                        value=""
                        class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm"></textarea></label>

                <div class="flex gap-2 justify-end">
                    <button class="bg-gray-200 px-3 py-2 rounded"
                        onclick="$('#addSlotModal').addClass('hidden')">Cancel</button>
                    <button id="submitAddSlot" class="bg-green-600 text-white px-3 py-2 rounded">Add</button>
                </div>
            </div>
        </div>
    </div>


    <div id="editSlotModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white w-full max-w-full md:max-w-md rounded-xl shadow-2xl overflow-hidden animate-fadeIn">

            <div class="bg-red-500 text-white py-4 px-6 text-center">
                <h2 class="text-2xl font-semibold tracking-wide">Edit Slot —
                    {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}
                </h2>
            </div>

            <div class="flex flex-col gap-4 text-sm p-4">
                <label class="text-lg text-gray-700">Row:
                    <select id="edit_slot_row" class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm">
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">Slot {{ $i }}</option>
                        @endfor
                    </select>
                </label>
                <input type="hidden" name="slot_id" id="edit_slot_id">

                <label class="text-lg text-gray-700">Start time: <input id="edit_start_time" type="time"
                        value="{{ sprintf('%02d:00', $startHour) }}"
                        class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm"></label>
                <label class="text-lg text-gray-700">End time: <input id="edit_end_time" type="time"
                        value="{{ sprintf('%02d:00', $startHour) }}"
                        class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm"></label>

                         <label class="text-lg text-gray-700">Note: 
                            <textarea id="edit_note" name="note" type="text"
                        value=""
                        class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm"></textarea></label>
                {{-- <label class="text-lg text-gray-700">Status: <select id="edit_slot_status" type="number" value="1"
                        min="1" class="border-0 px-2 py-2 rounded w-full bg-gray-100 text-sm">
                        <option value="1">Available</option>
                        <option value="0">Booked</option>
                    </select>
                </label> --}}
                <div class="flex gap-2 justify-between">
                    <button id="delete-slot-btn" class="bg-red-600 text-white px-3 py-2 rounded">Delete</button>
                    <div>
                        <button class="bg-gray-200 px-3 py-2 rounded"
                            onclick="$('#editSlotModal').addClass('hidden')">Cancel</button>
                        <button id="submitEditSlot" class="bg-green-600 text-white px-3 py-2 rounded">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>





    <!-- Delete Confirmation Modal -->
    <div class="delete-modal fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
            <!-- Modal Header -->
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Confirm Delete</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i> <!-- Close Icon -->
                </button>
            </div>
            <!-- Modal Body -->
            <div class="mt-4 text-gray-600">
                <p>Are you sure you want to delete this booking? This action cannot be undone.</p>
            </div>
            <!-- Modal Footer -->
            <div class="mt-6 flex justify-end gap-4">
                <button class="cancel-btn bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
                    Cancel
                </button>
                <form id="delete-form" method="POST" action="" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="confirm-btn bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Confirm
                    </button>
                </form>
            </div>
        </div>
    </div>


    <style>
        .slot-bar {
            transition: transform .15s ease, box-shadow .15s ease;
            position: absolute;
        }

        .slot-bar.dragging {
            transform: scale(1.02);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .2);
            z-index: 9999 !important;
        }

        .grid-overlay {
            pointer-events: none;
        }

        .resize-handle {
            width: 10px;
            height: 100%;
            background: rgba(0, 0, 0, 0.1);
            cursor: ew-resize;
            position: absolute;
            right: 0;
            top: 0;
        }
    </style>


    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">


    {{--
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> --}}
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <script>
        $(function() {
            // config from blade
            const startHour = {{ $startHour }};
            const endHour = {{ $endHour }};
            let snapStep = parseInt($('#snapStep').val() || {{ $minutesPerStepDefault }}); // minutes
            const pixelsPerMinute = {{ $pixelsPerMinute }};
            const totalMinutes = {{ $totalMinutes }};
            const boardWidth = {{ $boardWidth }};
            const date = "{{ $date }}";

            // draw minute grid ticks in each row for better visual
            function drawGrid() {
                $('.timeline-row').each(function() {
                    let $g = $(this).find('.grid-overlay');
                    $g.empty();
                    // render vertical lines for each snapStep
                    for (let m = 0; m <= totalMinutes; m += snapStep) {
                        let left = Math.round(m * pixelsPerMinute);
                        let $line = $('<div>').css({
                            position: 'absolute',
                            left: left + 'px',
                            top: 0,
                            bottom: 0,
                            width: '1px',
                            background: (m % 60 === 0) ? 'rgba(0,0,0,0.06)' : 'rgba(0,0,0,0.03)'
                        });
                        $g.append($line);
                    }
                });
            }
            drawGrid();

            // When snap changed
            $('#snapStep').change(function() {
                snapStep = parseInt($(this).val());
                drawGrid();
            });

            // helper: convert left px to HH:MM (snapped)
            function pxToTime(leftPx) {
                let minutes = Math.round(leftPx / pixelsPerMinute);
                // snap to nearest snapStep
                minutes = Math.round(minutes / snapStep) * snapStep;
                // clamp
                minutes = Math.max(0, Math.min(totalMinutes - snapStep, minutes));
                let hh = Math.floor(minutes / 60) + startHour;
                let mm = minutes % 60;
                return ('0' + hh).slice(-2) + ':' + ('0' + mm).slice(-2);
            }

            function timeToPx(hhmm) {
                let parts = hhmm.split(':');
                let minutes = (parseInt(parts[0]) - startHour) * 60 + parseInt(parts[1]);
                return Math.round(minutes * pixelsPerMinute);
            }

            // Make slot-bars draggable (both axis)
            function makeBarsDraggable() {


                const rowHeight = $('.timeline-row').first().outerHeight();

                $('.slot-bar').not('.booked').draggable({
                    cancel: '.resize-handle',
                    grid: [1, rowHeight],
                    scroll: true,

                    start: function() {
                        $(this).addClass('dragging');
                    },

                    drag: function(e, ui) {
                        // ONLY clamp horizontally
                        let $bar = $(this);
                        let $timeline = $bar.closest('.timeline-row');
                        let maxLeft = $timeline.width() - $bar.outerWidth();

                        if (ui.position.left < 0) ui.position.left = 0;
                        if (ui.position.left > maxLeft) ui.position.left = maxLeft;
                    },

                    stop: function(e, ui) {

                        let $bar = $(this);
                        $bar.removeClass('dragging');

                        // ✅ Correct row detection
                        let barTop = $bar.offset().top + ($bar.outerHeight() / 2);
                        let rowIndex = null;

                        $('.slot-row').each(function() {
                            let top = $(this).offset().top;
                            let bottom = top + $(this).outerHeight();
                            if (barTop >= top && barTop <= bottom) {
                                rowIndex = $(this).data('row');
                            }
                        });

                        if (!rowIndex) {
                            rowIndex = $bar.closest('.slot-row').data('row');
                        }

                        // Move DOM once
                        let $targetTimeline = $(`.slot-row[data-row="${rowIndex}"] .timeline-row`);
                        $bar.appendTo($targetTimeline)
                            .css({
                                top: 12,
                                left: ui.position.left
                            });

                        $bar.data('row', rowIndex);

                        // X snapping (unchanged)
                        let snappedLeft = Math.round(
                            (ui.position.left / pixelsPerMinute) / snapStep
                        ) * snapStep * pixelsPerMinute;

                        $bar.css('left', snappedLeft + 'px');

                        let newStart = pxToTime(snappedLeft);
                        let duration = parseInt($bar.data('duration'));

                        let [h, m] = newStart.split(':').map(Number);
                        let startMin = (h - startHour) * 60 + m;
                        let endMin = startMin + duration;

                        let eh = Math.floor(endMin / 60) + startHour;
                        let em = endMin % 60;
                        let newEnd = ('0' + eh).slice(-2) + ':' + ('0' + em).slice(-2);

                        // ⭐ Save via AJAX
                        $.post("{{ route('admin.calendar.slot.move') }}", {
                            _token: '{{ csrf_token() }}',
                            id: $bar.data('id'),
                            slot: rowIndex,
                            start_time: newStart,
                            end_time: newEnd,
                            date: date
                        }).done(function(res) {

                            if (res.success) {
                                $bar.data('start', newStart);
                                $bar.data('end', newEnd);
                                $bar.data('duration', duration);
                                $bar.find('.font-semibold').text(newStart + ' - ' + newEnd);
                                toast('Slot moved', 'success');
                                setTimeout(() => location.reload(), 600);
                            } else {
                                toast(res.error || 'Validation error', 'error');
                            }
                        }).fail(function(xhr) {
                            let msg = xhr.responseJSON?.error || 'Slot conflict error';
                            toast(msg, 'error');
                            setTimeout(() => location.reload(), 600);
                        });


                    }
                });


            }



            function makeBarsResizable() {
                $(".slot-bar").not(".booked").each(function() {
                    // ensure the handle is positioned at right (in case inline styles change)
                    $(this).find('.resize-handle').css({
                        right: '0px'
                    });
                });

                $(".slot-bar").not(".booked").resizable({
                    handles: {
                        'e': '.resize-handle'
                    }, // resize only from right
                    grid: [pixelsPerMinute * snapStep, 0], // snap width to minutes
                    start: function(e, ui) {
                        $(this).addClass("dragging");
                        // lock cursor to resize while resizing
                        $('body').css('cursor', 'ew-resize');
                    },
                    resize: function(e, ui) {
                        // Keep the handle at the right edge (so it visually stays under cursor)
                        ui.element.find(".resize-handle").css({
                            right: '0px'
                        });

                        // keep global cursor as resize during action
                        $('body').css('cursor', 'ew-resize');
                    },
                    stop: function(e, ui) {
                        $(this).removeClass("dragging");
                        // reset cursor
                        $('body').css('cursor', '');

                        let $bar = ui.element;

                        // calculate duration (minutes) from width (snapped)
                        let newWidth = ui.size.width;
                        let minutes = Math.round(newWidth / pixelsPerMinute);
                        minutes = Math.round(minutes / snapStep) * snapStep;

                        // determine start time from left pos
                        let left = parseInt($bar.css('left'), 10) || 0;
                        let start = pxToTime(left);

                        // calc new end time
                        let parts = start.split(':').map(Number);
                        let startMin = (parts[0] - startHour) * 60 + parts[1];
                        let endMin = startMin + minutes;
                        let eh = Math.floor(endMin / 60) + startHour;
                        let em = endMin % 60;
                        let newEnd = ('0' + eh).slice(-2) + ':' + ('0' + em).slice(-2);

                        // update label + data attrs
                        $bar.find(".font-semibold").text(start + " - " + newEnd);
                        $bar.data('end', newEnd);
                        $bar.data('duration', minutes);

                        // build payload for the SAME edit route (no new route)
                        let payload = {
                            _token: '{{ csrf_token() }}',
                            date: date,
                            slot: $bar.data('row') ?? $bar.data('slot') ?? $bar.attr('data-row'),
                            start_time: start,
                            end_time: newEnd,
                            id: $bar.data('id'),
                            status: $bar.data('status') ?? 1
                        };

                        // use your existing edit route (editslot)
                        $.post("{{ route('admin.calendar.editslot') }}", payload)
                            .done(function(res) {
                                if (res.success) {
                                    toast("Slot updated", "success");
                                    setTimeout(() => location.reload(), 400);
                                    // optionally update any UI counters if needed
                                } else {
                                    toast(res.error || res.message || "Failed to update slot",
                                        "error");
                                    // revert UI? reload for safety
                                    setTimeout(() => location.reload(), 600);
                                }
                            })
                            .fail(function() {
                                toast("Server error", "error");
                                // consider reloading to ensure data consistency
                            });
                    }
                });
            }



            makeBarsDraggable();
            makeBarsResizable();


            // click bar -> details
            $(document).on('click', '.slot-bar', function(e) {
                // if ($(e.target).closest('.delete-slot-btn').length) return;
                let id = $(this).data('id');

                $.get("{{ route('admin.calendar.slot.details') }}", {
                        id: id
                    })
                    .done(function(res) {

                        if (!res.available && res.booking_id == null) {
                           
                            // slot empty → open edit modal
                            $('#editSlotModal').removeClass('hidden');
                            $('#edit_slot_row').val(res.slot);
                            $('#edit_start_time').val(res.start_time);
                            $('#edit_end_time').val(res.end_time);
                            $('#edit_slot_id').val(res.id);
                            $('#edit_note').val(res.admin_note ?? '');
                            $('#delete-slot-btn').data('id', res.id);
                            $('#edit_slot_status').val(res.available);



                            return;
                        }


                        $('.delete-booking').attr('id', res.booking_id);
                        var url = "{{ route('booking.reschedule', ':data') }}"
                            url = url.replace(':data', res.booking_id);
                        $('.reschedule-booking').attr('href', url);
                        let html = `
                <!-- BOOKING ID -->

                   <div class="flex">
                      <div class="text-lg font-bold">#${res.booking_id}</div>
                      
                    </div>

              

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


                </div>

                <!-- NOTE BOX -->
                <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mt-6">
                    <div class="text-sm text-gray-700">
                        <b>Note by admin :</b> <textarea  id="admin_note" name="admin_note"  class="w-full mt-2 p-2 border border-blue-200 rounded-lg bg-blue-100 text-sm text-gray-800">${res.admin_note??''}</textarea>
                        <button id="saveAdminNote" data-booking-id="${res.slot_id}" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded-lg text-sm">Save Note</button>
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

                        if (res.status === 'completed') {
                            $('#jobCompleted').addClass('cursor-not-allowed').attr('disabled', true)
                                .html('Job Completed');

                        }

                        $('#detailsContent')
                            .data("slot-id", res.slot_id)
                            .data("booking-id", res.booking_id)
                            .html(html);

                        $('#detailsModal').removeClass('hidden');


                         $('#saveAdminNote').click(function() {
                let payload = {
                    _token: '{{ csrf_token() }}',
                    note : $('#admin_note').val(),
                    id: $(this).data('booking-id'),
                };

                $.post("{{ route('admin.calendar.updatenote') }}", payload)
                    .done(function(res) {
                        if (res.success) {
                            toast('Note updated', 'success');
                            //setTimeout(() => location.reload(), 400);
                        } else toast(res.error || res.message || 'Failed', 'error');
                    }).fail(function(xhr) {
                        let msg = 'Server error';
                        if (xhr.responseJSON?.error) msg = xhr.responseJSON.error;
                        toast(msg, 'error');
                    });
            });


                    })
                    .fail(function() {
                        toast('Failed to load details', 'error');
                    });




            });

            // click delete
            $(document).on('click', '#delete-slot-btn', function(e) {
                e.stopPropagation();
                if (!confirm('Delete this slot?')) return;
                let id = $(this).data('id');
                $.post("{{ route('admin.calendar.deleteslot') }}", {
                        _token: '{{ csrf_token() }}',
                        id: id,
                    })
                    .done(function(res) {
                        if (res.success) {
                            toast('Deleted', 'success');
                            setTimeout(() => location.reload(), 400);
                        } else toast(res.message || 'Failed', 'error');
                    }).fail(() => toast('Server error', 'error'));
            });

            // clicking empty timeline to add slot (calculate time from click)
            $(document).on('click', '.timeline-row', function(e) {
                // if clicked on bar or its children, don't open modal (handled above)
                if ($(e.target).closest('.slot-bar').length) return;
                // find clicked position relative to timeline
                let offset = $(this).offset();
                let x = e.pageX - offset.left;
                x = Math.max(0, Math.min(x, boardWidth - 1));
                let minutes = Math.round(x / pixelsPerMinute);
                minutes = Math.round(minutes / snapStep) * snapStep;
                let hh = Math.floor(minutes / 60) + startHour;
                let mm = minutes % 60;
                let timeStr = ('0' + hh).slice(-2) + ':' + ('0' + mm).slice(-2);
                // set form values and open add modal
                let row = $(this).closest('.slot-row').data('row');
                $('#add_slot_row').val(row);
                $('#add_start_time').val(timeStr);
                $('#add_duration').val(60);
                // $('#addSlotModal').removeClass('hidden');
            });

            // open add / recurring buttons
            // $('#openAddSlot').click(() => $('#addSlotModal').removeClass('hidden'));

            // add slot submit
            $('#submitAddSlot').click(function() {
                let payload = {
                    _token: '{{ csrf_token() }}',
                    date: date,
                    slot: $('#add_slot_row').val(),
                    start_time: $('#add_start_time').val(),
                    duration: parseInt($('#add_duration').val()) || 60,
                    note: $('#add_note').val(),
                };
                // compute end_time
                let parts = payload.start_time.split(':');
                let startMin = (parseInt(parts[0]) * 60) + parseInt(parts[1]);
                let endMin = startMin + payload.duration;
                let eh = Math.floor(endMin / 60) % 24;
                let em = endMin % 60;
                payload.end_time = ('0' + eh).slice(-2) + ':' + ('0' + em).slice(-2);

                $.post("{{ route('admin.calendar.addslot') }}", payload)
                    .done(function(res) {
                        if (res.success) {
                            toast('Slot added', 'success');
                            setTimeout(() => location.reload(), 400);
                        } else toast(res.error || res.message || 'Failed', 'error');
                    }).fail(function(xhr) {
                        let msg = 'Server error';
                        if (xhr.responseJSON?.error) msg = xhr.responseJSON.error;
                        toast(msg, 'error');
                    });
            });


            $('#submitEditSlot').click(function() {
                let payload = {
                    _token: '{{ csrf_token() }}',
                    date: date,
                    slot: $('#edit_slot_row').val(),
                    start_time: $('#edit_start_time').val(),
                    end_time: $('#edit_end_time').val(),
                    status: $('#edit_slot_status').val(),
                    id: $('#edit_slot_id').val(),
                    note : $('#edit_note').val()
                };

                $.post("{{ route('admin.calendar.editslot') }}", payload)
                    .done(function(res) {
                        if (res.success) {
                            toast('Slot edited', 'success');
                            setTimeout(() => location.reload(), 400);
                        } else toast(res.error || res.message || 'Failed', 'error');
                    }).fail(function(xhr) {
                        let msg = 'Server error';
                        if (xhr.responseJSON?.error) msg = xhr.responseJSON.error;
                        toast(msg, 'error');
                    });
            });



            // tiny toast
            function toast(msg, type = 'info') {
                let bg = 'bg-white border';
                if (type === 'success') bg = 'bg-green-50 border-green-300';
                if (type === 'error') bg = 'bg-red-50 border-red-300';
                let $t = $('<div>').text(msg).addClass('fixed right-4 bottom-4 p-3 rounded shadow ' + bg);
                $('body').append($t);
                setTimeout(() => $t.fadeOut(200, () => $t.remove()), 2000);
            }



            /* -----------------------------------------------------
               DRAG-TO-CREATE NEW SLOT (30 Minutes)
            ------------------------------------------------------ */

            // mode flag
            let createMode = false;

            // Click Add Slot → activate drag-create mode
            $("#openAddSlot").on("click", function() {
                createMode = true;
                $(this).text("Click & Drag on Grid...");
                $(this).addClass("bg-blue-600").removeClass("bg-green-600");

                // visual indicator
                //   $(".timeline-row").addClass("ring-2 ring-blue-400 ring-inset");
            });

            // Disable mode when clicking anywhere outside
            $(document).on("click", function(e) {
                if (!$(e.target).closest("#openAddSlot").length &&
                    !$(e.target).closest(".timeline-row").length
                ) {
                    disableCreateMode();
                }
            });

            function disableCreateMode() {
                createMode = false;
                // $("#openAddSlot").text("+ Add Slot")
                //     .removeClass("bg-blue-600")
                //     .addClass("bg-green-600");

                $(".timeline-row").removeClass("ring-2 ring-blue-400");
            }

            /* -----------------------------------------------------
               USER DRAGS → CREATE SLOT AUTOMATICALLY (30min)
            ------------------------------------------------------ */
            let creating = false;
            let ghostVisible = false;

            $('#openAddSlot').click(function() {
                creating = true;
            });

            // Show ghost ONLY inside grid
            $('.timeline-row').on('mouseenter', function() {
                if (!creating) return;

                // Create ghost once
                if (!$('#newSlotGhost').length) {
                    $('body').append(`
                    <div id="newSlotGhost"
                        class="absolute bg-blue-300/40 border border-blue-500 rounded shadow pointer-events-none"
                        style="width:${60 * pixelsPerMinute}px; height:60px; top:-9999px; left:-9999px; z-index:99999;">
                    </div>
                `);
                }
                ghostVisible = true;
            });

            // Hide ghost on exit
            $('.timeline-row').on('mouseleave', function() {
                ghostVisible = false;
                $('#newSlotGhost').css({
                    top: "-9999px",
                    left: "-9999px"
                });
            });

            // Move ghost (ONLY when inside row)
            $(document).on('mousemove', function(e) {
                if (!creating || !ghostVisible) return;

                $('#newSlotGhost').css({
                    top: e.pageY - 30 + 'px',
                    left: e.pageX - (15 * pixelsPerMinute) + 'px'
                });
            });

            // Mouse Drop
            $(document).on('mouseup', function(e) {
                if (!creating) return;

                let $ghost = $('#newSlotGhost');

                // If ghost is not visible → cancel
                if (!ghostVisible || $ghost.css('top') === "-9999px") {
                    creating = false;
                    $ghost.remove();
                    return;
                }

                creating = false;

                let dropX = e.pageX;
                let dropY = e.pageY;

                // detect dropped row
                let detectedRow = null;
                $('.slot-row').each(function() {
                    let offset = $(this).offset();
                    let h = $(this).height();

                    if (dropY >= offset.top && dropY <= offset.top + h) {
                        detectedRow = $(this).data('row');
                    }
                });

                $ghost.remove();

                if (!detectedRow) return;

                let $timeline = $(`.slot-row[data-row="${detectedRow}"]`).find('.timeline-row');
                let tOffset = $timeline.offset().left;

                let leftPx = dropX - tOffset;
                if (leftPx < 0) leftPx = 0;

                // Snap to 15 minutes
                let minutes = Math.round(leftPx / pixelsPerMinute);
                minutes = Math.round(minutes / 15) * 15;

                let snappedLeft = minutes * pixelsPerMinute;

                // Convert to time
                let hh = Math.floor(minutes / 60) + startHour;
                let mm = minutes % 60;
                let startTime = ('0' + hh).slice(-2) + ':' + ('0' + mm).slice(-2);

                // End time +30 min
                let endMinutes = minutes + 60;
                let eh = Math.floor(endMinutes / 60) + startHour;
                let em = endMinutes % 60;
                let endTime = ('0' + eh).slice(-2) + ':' + ('0' + em).slice(-2);

                // Create via AJAX
                $.post("{{ route('admin.calendar.addslot') }}", {
                    _token: '{{ csrf_token() }}',
                    slot: detectedRow,
                    start_time: startTime,
                    end_time: endTime,
                    date: date
                }).done(function(res) {
                    if (res.success) {
                        location.reload();
                    } else {
                        toast(res.message || 'Error creating slot', 'error');
                    }
                });
            });




        });
    </script>

    <script>
        let confirmSlotId = null;
        let confirmBookingId = null;

        // ==========================
        // When admin clicks "Job Completed"
        // ==========================
        $(document).on("click", "#jobCompleted", function() {

            let slotId = $("#detailsContent").data("slot-id");
            let bookingId = $("#detailsContent").data("booking-id");

            $.ajax({
                url: "{{ route('admin.calendar.checkSlotTime') }}",
                type: "GET",
                data: {
                    slot_id: slotId
                },
                success: function(res) {

                    // If slot ends in future → show Tailwind confirm modal
                    if (res.need_confirmation) {

                        confirmSlotId = slotId;
                        confirmBookingId = bookingId;

                        $("#confirmModal").removeClass("hidden").addClass("flex");

                    } else {

                        // Otherwise → instantly mark completed
                        completeJobOnly(bookingId);
                    }
                },
                error: function() {
                    alert("Something went wrong.");
                }
            });
        });


        // ==========================
        // NO BUTTON (Only complete job)
        // ==========================
        $("#confirmNo").on("click", function() {
            $("#confirmModal").addClass("hidden");
            completeJobOnly(confirmBookingId);
        });


        // ==========================
        // YES BUTTON (Complete + create remaining slot)
        // ==========================
        $("#confirmYes").on("click", function() {
            $("#confirmModal").addClass("hidden");
            completeJobWithRemaining(confirmSlotId, confirmBookingId);
        });

        $("#confirmClose").on("click", function() {
            $("#confirmModal").addClass("hidden");
        });



        // ==========================
        // AJAX: Complete Only
        // ==========================
        function completeJobOnly(bookingId) {
            $.ajax({
                url: "{{ route('admin.calendar.completeOnly') }}",
                type: "POST",
                data: {
                    booking_id: bookingId,
                    _token: "{{ csrf_token() }}"
                },
                success: function() {

                    $.toast('success', {
                        message: 'Job marked as completed',
                        duration: 4000,
                    });

                    setTimeout(() => location.reload(), 400);
                },
                error: function() {

                    $.toast('error', {
                        message: 'Failed to complete booking.',
                        duration: 4000,
                    });

                    setTimeout(() => location.reload(), 400);
                }
            });
        }


        // ==========================
        // AJAX: Complete + Create Remaining Slot
        // ==========================
        function completeJobWithRemaining(slotId, bookingId) {
            $.ajax({
                url: "{{ route('admin.calendar.completeWithRemaining') }}",
                type: "POST",
                data: {
                    slot_id: slotId,
                    booking_id: bookingId,
                    _token: "{{ csrf_token() }}"
                },
                success: function() {
                    $.toast('success', {
                        message: 'Job completed & remaining slot created',
                        duration: 4000,
                    });
                    setTimeout(() => location.reload(), 400);
                },
                error: function() {

                    $.toast('error', {
                        message: 'Failed to complete with remaining slot.',
                        duration: 4000,
                    });
                    setTimeout(() => location.reload(), 400);

                }
            });
        }
    </script>


    <script>
        $(function() {

            // Initialize datepicker
            $("#calendarPicker").datepicker({
                dateFormat: "yy-mm-dd",
                onSelect: function(dateText) {
                    // Redirect with date parameter
                    window.location.href = "{{ route('admin.calendar') }}" + "?date=" + dateText;
                }
            });

            // Show datepicker when button clicked
            $("#openDatepicker").click(function() {
                $("#calendarPicker").datepicker("show");
            });

        });
    </script>


    <script>
            // Open the modal when "Delete" button is clicked
            $('.delete-booking').on('click', function(e) {
                e.preventDefault();
                var id = $(this).attr('id');
                // Update the action attribute of the delete form
                var url = "{{ route('admin.bookings.destroy', ':data') }}";
                url = url.replace(':data', id);
                $('#delete-form').attr('action', url);
                $('.delete-modal').removeClass('hidden'); // Show modal
                $('#detailsModal').addClass('hidden');
            });
            // Close the modal when "Cancel" or close icon is clicked
            $('.close-modal, .cancel-btn').on('click', function() {
                $('.delete-modal').addClass('hidden'); // Hide modal
            });
            // Optional: Close modal when clicking outside of the modal content
            $('.delete-modal').on('click', function(e) {
                if ($(e.target).is('.delete-modal')) {
                    $('.delete-modal').addClass('hidden');
                }
            });
    </script>


<script>
    $('#edit_start_time, #edit_end_time').on('click', function () {
        if (this.showPicker) {
            this.showPicker();
        }
    });
</script>

<script>


    
</script>



@endsection
