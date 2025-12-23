@extends('admin.layouts.app')

@section('content')

@php
use Carbon\Carbon;
$year = now()->year;
$month = now()->month;

$start = Carbon::create($year, $month, 1)->startOfMonth();
$end = Carbon::create($year, $month, 1)->endOfMonth();
$firstDay = $start->dayOfWeek;
@endphp

<h1 class="text-2xl font-bold mb-6">Manage Date Availability</h1>

<div class="grid grid-cols-7 gap-2 mb-3">
    @for ($i = 0; $i < $firstDay; $i++)
        <div></div>
    @endfor

    @for ($day = $start->copy(); $day->lte($end); $day->addDay())
        @php
            $d = $day->format('Y-m-d');
            $slot = $dates[$d] ?? null;

            $color = match(optional($slot)->status) {
                "many" => "bg-blue-100 border-blue-500",
                "few"  => "bg-green-100 border-green-500",
                "call" => "bg-yellow-100 border-yellow-500",
                "none" => "bg-red-100 border-red-500",
                default => "bg-gray-100 border-gray-300",
            };
        @endphp

        <div 
            class="date-btn border {{ $color }} p-4 rounded-xl cursor-pointer text-center"
            data-date="{{ $d }}"
        >
            {{ $day->day }}
        </div>
    @endfor
</div>

{{-- Modal --}}

<div id="modal" class="fixed  inset-0 bg-black/50 hidden items-center flex justify-center">
    <div class="bg-white p-6 rounded-xl w-80 ">

        <h2 class="text-lg font-semibold mb-3">Set availability for <span id="modal-date"></span></h2>

        <select id="status" class="border p-2 w-full rounded mb-3">
            <option value="many">Many slots</option>
            <option value="few">Few slots</option>
            <option value="call">Please call</option>
            <option value="none">No slots</option>
        </select>

        <input type="number" id="available" class="border p-2 w-full rounded mb-4" placeholder="Number of slots">

        <button id="save"
            class="bg-blue-600 text-white px-4 py-2 rounded w-full">Save</button>

    </div>
</div>

<script>
$(".date-btn").click(function() {
    $("#modal").removeClass("hidden");
    $("#modal-date").text($(this).data("date"));
    $("#modal").data("date", $(this).data("date"));
});

$("#save").click(function() {
    $.post("{{ route('admin.dates.update') }}", {
        _token: "{{ csrf_token() }}",
        date: $("#modal").data("date"),
        status: $("#status").val(),
        available: $("#available").val()
    }, function() {
        location.reload();
    });
});
</script>

@endsection
