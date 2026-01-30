@extends('layouts.app') @section('content')
    <div class="main mx-auto w-full p-4 bg-color-primary max-w-screen-xl">
        <div class="section relative sm:rounded-lg bg-[var(--first)] ">
            <div class="w-full mx-auto p-6 text-color-primary rounded-lg ">
                <h2 class="md:text-3xl text-2xl text-left font-bold heading text-logo-color-primary inline ">
                    Book <span class="text-logo-color-secondary inline">Service </span>
                </h2> <br />
                <form class="rounded-lg bg-card text-card-foreground shadow-sm shadow-[var(--shadow-form)] border-0"
                    action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                     @auth('admin')
                    <input type="hidden" name="created_by" value="admin">
                    @else
                       <input type="hidden" name="created_by" value="{{ request('created_by')??'user' }}">
                    @endauth
                   
                    @csrf
                    <div class="md:p-8 p-4">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div
                                    class=" w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold bg-gradient-to-r from-[--third] to-[--second] text-white ">
                                    1</div><span class="ml-2 md:text-lg text-xs font-medium">Your Details</span>
                                <div
                                    class="w-16 h-1 mx-4 rounded md:flex hidden  bg-gradient-to-r from-[--third] to-[--second] ">
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div
                                    class=" w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold bg-color-primary text-color-primary step-element-2 ">
                                    2</div><span class="ml-2 md:text-lg text-xs font-medium">Services</span>
                                <div class=" w-16 h-1 mx-4 md:flex hidden rounded bg-color-primary step-element-2"></div>
                            </div>
                            <div class="flex items-center">
                                <div
                                    class=" w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold bg-color-primary text-color-primary step-element-3 ">
                                    3</div><span class="ml-2 md:text-lg text-xs  font-medium">Date & Time</span>
                            </div>
                        </div>
                        <div aria-valuemax="100" aria-valuemin="0" role="progressbar" data-state="indeterminate"
                            data-max="100" class="relative w-full overflow-hidden rounded-full bg-color-primary h-2">
                            <div data-state="indeterminate" data-max="100" id="progressBar"
                                class="h-full w-full flex-1 bg-gradient-to-r from-[--third] to-[--second] transition-all duration-500 ease-out"
                                style="transform: translateX(-66%);"></div>
                        </div>
                    </div>

                    <div class="p-8 steps step-1 shadow-md bg-white rounded-md">
                        <div class="mb-8">
                            <div class="space-y-6">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm md:text-base ">
                                    <div class="flex flex-col text-sm md:text-base col-span-full">
                                        <label class="text-sm md:text-base  font-medium" for="car_maker">Car maker </label>
                                        <select class="my-2 form-select !bg-blue-50 border-transparent p-2 rounded-md"
                                            id="car_maker" name="car_maker" required>
                                            <option value="">Loading brands...</option>
                                        </select>
                                    </div>

                                    <div class="flex flex-col text-sm md:text-base col-span-full">
                                        <label class="text-sm md:text-base  font-medium" for="car_model">Car model</label>
                                        <select
                                            class="my-2 form-select !bg-blue-50  border-transparent p-2 rounded-md text-sm md:text-base "
                                            id="car_model" name="car_model" required>
                                            <option value="">Select maker first</option>
                                        </select>
                                    </div>

                                    <div class="col-span-full">
                                        <strong>Your car size: <strong class="text-sm md:text-lg  text-red-500"
                                                id="size"></strong></strong>
                                        <input type="hidden" id="car_size" name="car_size">
                                    </div>

                                    <div class="flex flex-col text-sm md:text-base ">
                                        <label class="text-sm md:text-base  font-medium" for="car_number">Car number
                                            plate</label>
                                        <input
                                            class=" my-2 form-input !bg-blue-50  border-transparent p-2 rounded-md text-sm md:text-base "
                                            id="car_number" name="car_number" type="text" required
                                            placeholder="Enter car number">
                                    </div>


                                    <div class="flex flex-col text-sm md:text-base ">
                                        <label
                                            class="text-sm md:text-base  font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                                            for="full_name">Full name</label>
                                        <input
                                            class=" my-2 form-input !bg-blue-50  border-transparent p-2 rounded-md text-sm md:text-base "
                                            id="full_name" name="full_name" type="text" required
                                            placeholder="Enter name">
                                    </div>

                                    <div class="flex flex-col text-sm md:text-base ">
                                        <label
                                            class="text-sm md:text-base  font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                                            for="phone">Phone number</label>
                                        <input
                                            class=" my-2 form-input !bg-blue-50  border-transparent p-2 rounded-md text-sm md:text-base "
                                            id="phone" name="phone" type="number" required
                                            placeholder="Enter phone (65) 85433218">
                                    </div>

                                    <div class="flex flex-col text-sm md:text-base ">
                                        <label
                                            class="text-sm md:text-base  font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                                            for="email">Email</label>
                                        <input
                                            class=" my-2 form-input !bg-blue-50  border-transparent p-2 rounded-md text-sm md:text-base "
                                            id="email" name="email" type="email" {{ request()->created_by=='admin' ? '' : 'required' }} placeholder="Enter email">
                                    </div>

                                </div>

                                <div class="grid grid-cols-1  gap-4">
                                    <!-- Grade -->
                                    <div class="flex flex-col text-sm md:text-base ">
                                        <label class="text-sm md:text-base  font-medium leading-none"
                                            for="notes">Notes</label>
                                        <textarea name="notes" id="notes" placeholder="optional notes"
                                            class="my-2 form-select !bg-blue-50  border-transparent p-2 rounded-md text-sm md:text-base "></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between pt-6 border-t border-border"> <button type="button" data-step=""
                                disabled class="cancel-button block ms-1 rounded-lg px-7 p-2 md:text-base  text-xs ">
                                {{ __('Previous') }}
                            </button>
                            <button type="button" data-step="2"
                                class="action-button block ms-1 rounded-lg px-7 p-2 next-step  md:text-base  text-xs ">
                                {{ __('Next Step') }} </button>
                        </div>
                    </div> {{-- step 2 --}}

                    <div class="p-8 step-2 bg-white rounded-lg shadow-md hidden steps">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6">Please select a Service Menu</h2>
                        <!-- Service Menus -->
                        <div id="menu-container" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach ($serviceMenus as $menu)
                                <div class="menu-card border rounded-xl overflow-hidden shadow-sm hover:shadow-md cursor-pointer transition"
                                    data-menu-id="{{ $menu->id }}">
                                    <div class="relative">
                                        <img src="{{ asset('images/services/' . $menu->image) }}"
                                            alt="{{ $menu->name }}" class="w-full h-40 object-cover">
                                        <div id="menu-layer-{{ $menu->id }}"
                                            class="menu-layer absolute inset-0 bg-black/40 flex items-center justify-center">
                                            <h3 class="text-white font-semibold text-lg text-center">{{ $menu->name }}
                                            </h3>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden services section -->
                                <div class="services-container hidden col-span-full mt-4"
                                    id="services-{{ $menu->id }}">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                        Please select the service under <span
                                            class="text-blue-600">{{ $menu->name }}</span>
                                    </h3>


                                    <div
                                        class="submenu-container cursor-pointer transition grid grid-cols-1 md:grid-cols-3 gap-4">
                                        @foreach ($menu->submenus as $submenu)
                                            <div class="submenu-card w-full relative rounded-lg shadow-sm hover:shadow-md overflow-hidden"
                                                data-submenu-id="{{ $submenu->id }}">
                                                <img src="{{ asset('images/services/' . $submenu->image) }}"
                                                    alt="{{ $submenu->name }}" class="w-full h-40 object-cover">
                                                <div id="submenu-layer-{{ $submenu->id }}"
                                                    class="submenu-layer absolute inset-0 bg-black/40 flex items-center justify-center">
                                                    <h3 class="text-white font-semibold text-lg text-center">
                                                        {{ $submenu->name }}
                                                    </h3>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">
                                        @foreach ($menu->services as $service)
                                            @php
                                                $prices = json_decode($service->price, true);
                                            @endphp
                                            <div data-submenu_id="{{ $service->service_submenu_id }}"
                                                class="service-card services-menu-{{ $service->service_menu_id }} services-submenu-{{ $service->service_submenu_id }}  {{ $service->service_submenu_id ? 'hidden' : 'flex' }}  md:flex-row flex-col  items-start gap-4 border rounded-xl p-4 hover:border-blue-500 transition cursor-pointer"
                                                data-id="{{ $service->id }}" data-name="{{ $service->name }}"
                                                data-menu_id="{{ $menu->id }}">
                                                <!-- Service Image -->
                                                <div
                                                    class="flex-shrink-0 md:w-16 md:h-16 w-full rounded-lg overflow-hidden bg-gray-100">
                                                    @if (!empty($service->image))
                                                        <img src="{{ asset('images/services/' . $service->image) }}"
                                                            alt="{{ $service->name }}"
                                                            class="w-full h-full object-cover">
                                                    @else
                                                        <div
                                                            class="w-full h-full flex items-center justify-center text-xs text-gray-400">
                                                            No Image</div>
                                                    @endif
                                                </div>

                                                <!-- Service Info -->
                                                <div class="flex-1">
                                                    <h4 class="font-semibold text-gray-800 mb-1">{{ $service->name }}</h4>
                                                    <p class="text-sm md:text-base  text-gray-500 mb-2">
                                                        {{ $service->description }}</p>
                                                    <!-- Price Section (Show only size or 'Price not defined') -->
                                                    @php
                                                        $prices = json_decode($service->price, true);
                                                    @endphp

                                                    <div class="text-xs text-gray-600">
                                                        @if (!empty($prices))
                                                            @foreach ($prices as $price)
                                                                @if (!empty($price['size']))
                                                                    <span
                                                                        class="inline-block size-{{ $price['size'] }} hidden  bg-gray-200 text-gray-800 px-2 py-0.5 rounded-full mr-1">
                                                                        {{ $price['size'] }}
                                                                    </span>

                                                                    <span data-service="{{ $service->id }}"
                                                                        class="inline-block price-{{ $price['size'] }} service-price hidden  bg-gray-200 text-gray-800 px-2 py-0.5 rounded-full mr-1">
                                                                        ${{ $price['amount'] }}
                                                                    </span>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <span class="text-gray-400 italic">Price not defined</span>
                                                        @endif
                                                    </div>

                                                    <!-- Time -->
                                                    <p class="text-xs md:text-sm text-red-500 mt-2 service-time"
                                                        data-time="{{ $service->time ?? 0 }}">
                                                        Processing Time: {{ $service->time }}
                                                        {{ $service->time > 1 ? 'minutes' : 'not defined' }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Hidden field for selected services -->
                        <input type="hidden" id="selected_services" name="selected_services">
                        <input type="hidden" id="min_time" name="min_time" value="60">

                        <p id="service-error" class="text-red-500 text-sm md:text-base  mt-3 hidden">Please select at
                            least one service.
                        </p>

                        <!-- Navigation Buttons -->
                        <div class="flex justify-between mt-8 border-t pt-6">
                            <button type="button" data-step="1"
                                class="cancel-button px-6 py-2 rounded-lg  md:text-base  text-xs">Previous</button>
                            <button type="button" data-step="3"
                                class="action-button px-6 py-2 rounded-lg next-step  md:text-base  text-xs">Next
                                Step</button>
                        </div>
                    </div>

                    <div class="md:p-8 p-8 px-2  steps step-3 shadow-md bg-white rounded-md">
                        <div class="mb-8">
                            <div class="w-full mx-auto md:p-6">
                                <div class="mt-6 bg-white rounded-xl p-6 shadow-sm">
                                    <!-- TOP BAR: Month Title + Prev/Next -->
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
                                    <div
                                        class="flex items-center gap-4 text-sm md:text-base  text-gray-600 mb-4 flex-wrap">
                                        {{-- <div class="flex items-center gap-2"><span
                                                class="w-3 h-3 rounded-full bg-blue-500"></span> Many slots</div> --}}
                                        <div class="flex items-center gap-2"><span
                                                class="w-3 h-3 rounded-full bg-green-500"></span> Open</div>
                                        {{-- <div class="flex items-center gap-2"><span
                                                class="w-3 h-3 rounded-full bg-yellow-400"></span> Please call</div> --}}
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
                                        <input type="hidden" id="amount" name="amount" value="0">
                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="flex justify-between pt-6 border-t border-border"> <button type="button"
                                data-step="2"
                                class="cancel-button block ms-1 rounded-lg px-7 p-2  md:text-base  text-xs">
                                {{ __('Previous') }} </button>
                            <button type="button" data-step="3"
                                class="action-button block ms-1 rounded-lg px-7 p-2 show-preview md:text-base  text-xs">
                                {{ __('Preview request') }} </button>
                            <button type="button" class="hidden previewBtn"></button>
                        </div>
                    </div>


                </form>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div id="previewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="bg-white w-full max-w-3xl rounded-xl shadow-2xl overflow-hidden animate-fadeIn">

            <!-- Header -->
            <div class="bg-red-500 text-white py-4 px-6 text-center">
                <h2 class="text-2xl font-semibold tracking-wide">Preview Your Request</h2>
            </div>

            <!-- Body -->
            <div class="p-6 max-h-[75vh] overflow-y-auto">

                <!-- Car info with price -->
                <div class="flex justify-between items-start border-b pb-4 mb-4">
                    <div class="space-y-1 text-sm md:text-base ">
                        <p><span class="font-semibold">Car maker:</span> <span id="previewCarMaker"></span></p>
                        <p><span class="font-semibold">Car model:</span> <span id="previewCarModel"></span></p>
                        <p><span class="font-semibold">Car size:</span> <span id="previewCarSize"></span></p>
                        <p><span class="font-semibold">Car number:</span> <span id="previewCarNumber"></span></p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">Estimated cost</p>
                        <p class="text-xl font-bold text-green-600" id="previewTotal"></p>
                        <p class="font-semibold text-red-500">Without GST</p>
                    </div>
                </div>

                <!-- Two Column Layout -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm md:text-base ">

                    <div class="space-y-2">
                        <p>
                            <span class="font-semibold">Full Name:</span>
                            <span id="previewName" class="text-gray-700"></span>
                        </p>

                        <p>
                            <span class="font-semibold">Phone:</span>
                            <span id="previewPhone" class="text-gray-700"></span>
                        </p>

                        <p>
                            <span class="font-semibold">Email:</span>
                            <span id="previewEmail" class="text-gray-700 break-all"></span>
                        </p>

                        <p>
                            <span class="font-semibold">Booking Day:</span>
                            <span id="previewDate" class="text-gray-700"></span>
                        </p>

                        <p>
                            <span class="font-semibold">Booking Time:</span>
                            <span id="previewTime" class="text-gray-700"></span>
                        </p>

                    </div>

                    <div class="space-y-2">

                        <div>
                            <p class="font-semibold">Services:</p>
                            <p id="previewService" class="text-gray-700"></p>
                        </div>



                    </div>

                    <p class="md:col-span-2">
                        <span class="font-semibold">Notes:</span>
                        <span id="previewNotes" class="text-gray-700"></span>
                    </p>

                </div>

                <!-- Message -->
                <p class="text-sm md:text-base  text-gray-500 mt-6 text-center">
                    Please review your details before submitting.<br>
                    You can edit any information by clicking the “Edit” button.
                </p>
            </div>

            <!-- Footer Buttons -->
            <div class="flex justify-end gap-4 bg-gray-50 px-6 py-4 border-t">
                <button id="editBtn"
                    class="px-6 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 transition">
                    Edit
                </button>

                <button id="previewSubmitBtn" type="submit" form="bookingForm"
                    class="px-6 py-2 rounded-lg bg-red-500 text-white  transition">
                    Submit
                </button>
            </div>

        </div>
    </div>



    {{-- DETAILS MODAL --}}
    <div id="detailsModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">

        <div
            class="bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden animate-fadeIn max-h-[90vh] overflow-y-scroll">

            <!-- HEADER -->
            <div class="bg-red-600 text-white px-6 py-4 flex justify-between items-center">
                <h2 class="text-xl font-bold">Your booking histories</h2>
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


    <!-- Submit Loader Overlay -->
    <div id="submitLoader" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm">

        <div class="bg-white rounded-2xl shadow-xl px-8 py-6 flex flex-col items-center gap-4">

            <!-- Spinner -->
            <div class="w-12 h-12 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>

            <!-- Text -->
            <p class="text-gray-700 font-medium text-center">
                Confirming your booking,<br>
                please wait...
            </p>

        </div>
    </div>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>


    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <style>
        .custom-multiselect {
            width: 100%;
            padding: 8px 10px !important;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            background-color: #fff;
            appearance: none;
            /* remove default arrow in some browsers */
            outline: none;
        }

        /* Optional: style selected options */
        .custom-multiselect option:checked {
            background-color: #0693E3;
            color: #fff;
        }

        .time-slot.disabled {
            opacity: 0.4;
            pointer-events: none;
            cursor: not-allowed !important;
        }
    </style>



    <script>
        $(document).ready(function() {

            $("#bookingForm").validate({
                onfocusout: function(element) {
                    this.element(element); // validate field on focus out
                },

                rules: {
                    car_maker: {
                        required: true
                    },
                    car_model: {
                        required: true
                    },
                    car_number: {
                        required: true
                    },
                    full_name: {
                        required: true,
                        minlength: 3
                    },
                    phone: {
                        required: true,
                        digits: true,
                        minlength: 8,
                        maxlength: 15
                    },
                    email: {
                        required: true,
                        email: true
                    }
                },

                messages: {
                    car_maker: "Please select car maker",
                    car_model: "Please select car model",
                    car_number: "Please enter car number",
                    full_name: "Enter your full name",
                    phone: "Enter a valid phone number",
                    email: "Enter a valid email address"
                },

                errorElement: "span",
                errorClass: "text-red-500 text-sm mt-1",
                highlight: function(element) {
                    $(element).addClass("border-red-500");
                },
                unhighlight: function(element) {
                    $(element).removeClass("border-red-500");
                }
            });

        });
    </script>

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

            $(".calendar-day").on("click", function() {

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
                    success: function(res) {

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
                                let todayDate = now.toLocaleDateString('en-CA');

                                let startTime = s.start_time; // "13:00"
                                let parts = startTime.split(':');

                                let slotMinutes = (parseInt(parts[0]) * 60) + parseInt(parts[
                                    1]);
                                let disabled = false;

                                // if slot start time is passed
                                if ((slotMinutes <= currentMinutes) && date == todayDate) {
                                    disabled = true;
                                }

                                if (checkSlotRowData.includes(s.start_time + '-' + s
                                        .end_time)) {
                                    return; // skip this iteration
                                }

                                html += `
                        <div class="time-slot 
                            border rounded-lg px-4 py-3 text-center cursor-pointer ${disabled ? 'disabled' : ''}"
                             data-start="${s.start_time}"
                              data-end="${s.end_time}"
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

                        $(".time-slot").on("click", function() {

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




        $(document).ready(function() {

        });
    </script>




    <script>
        $(document).ready(function() {

            // Select card
            // $(".service-card").click(function() {
            //     $(".service-card").removeClass("border-blue-500 bg-blue-50");
            //     $(this).addClass("border-blue-500 bg-blue-50");

            //     let id = $(this).data("id");
            //     $("#selected_service").val(id);
            //     $("#service-error").addClass("hidden");
            // });

            let selectedServices = [];

            // Expand menu on click
            $(".menu-card").click(function() {
                const menuId = $(this).data("menu-id");

                // Remove border and bg from all menu cards
                // $(".menu-layer").removeClass("bg-green/40");

                // // Add border and bg to the clicked menu card
                // $(this).find(".menu-layer").addClass("bg-blue-500/40").removeClass("bg-black/40");

                $(".services-container").not("#services-" + menuId).slideUp();
                $("#services-" + menuId).slideToggle();

                var size = $('#size').text();
                // make size uppercase
                size = size.toUpperCase();
                $('.size-' + size).removeClass('hidden');
                $('.price-' + size).removeClass('hidden');
            });

            $(document).on('click', '.submenu-card', function() {
                //toggle class bg-blue-500/40 services under this submenu
                const submenuId = $(this).data("submenu-id");
                // $(this).toggleClass("bg-blue-500/40");
                $(".services-submenu-" + submenuId).slideToggle();
            });

            // Select or deselect services


            $(document).on('click', '.service-card', function() {
                const id = $(this).data('id');
                const menuId = $(this).data('menu_id');
                const submenuId = $(this).data('submenu_id');
                $(this).toggleClass('border-blue-500 bg-blue-100');




                if ($(this).hasClass('border-blue-500')) {
                    selectedServices.push(id);
                } else {
                    selectedServices = selectedServices.filter(item => item !== id);
                }

                $("#selected_services").val(selectedServices.join(','));
                $("#service-error").addClass("hidden");


                let count = 0;
                selectedServices.forEach(function(serviceId) {
                    let serviceCard = $('.service-card[data-id="' + serviceId + '"]');
                    let serviceMenuId = serviceCard.data('menu_id');
                    if (serviceMenuId == menuId) {
                        count++;
                    }
                });
                if (count > 0) {
                    $('#menu-layer-' + menuId).addClass("bg-blue-500/40").removeClass("bg-black/40");
                } else {
                    $('#menu-layer-' + menuId).removeClass("bg-blue-500/40").addClass("bg-black/40");
                }
                // count selected services and if more than 0, add green bg to submenu card

                let count2 = 0;
                selectedServices.forEach(function(serviceId) {
                    let serviceCard = $('.service-card[data-id="' + serviceId + '"]');
                    let serviceMenuId = serviceCard.data('menu_id');
                    let serviceSubmenuId = serviceCard.data('submenu_id');
                    if (serviceMenuId == menuId && serviceSubmenuId == submenuId) {
                        count2++;
                    }
                });
                if (count2 > 0) {
                    $('#submenu-layer-' + submenuId).addClass("bg-blue-500/40").removeClass("bg-black/40");
                } else {
                    $('#submenu-layer-' + submenuId).removeClass("bg-blue-500/40").addClass("bg-black/40");
                }


            });


            // Step navigation
            $(".steps").addClass("hidden");
            $(".step-1").removeClass("hidden");

            $(".action-button, .cancel-button").click(function() {
                let step = $(this).data("step");
                let missingFields = [];

                // Validation for Step 1 → Step 2
                if ($(this).hasClass("next-step") && step == 2) {
                    $(".step-1").find("input[required], select[required], textarea[required]").each(
                        function() {
                            if (!$(this).val() || $(this).val().length === 0) {
                                let label = $("label[for='" + $(this).attr("id") + "']").text() || $(
                                    this).attr("name");
                                missingFields.push(label.trim());
                            }
                        });
                }

                // Validation for Step 2 → Step 3
                if ($(this).hasClass("next-step") && step == 3) {
                    // if ($("#selected_service").val() === "") {
                    //     $("#service-error").removeClass("hidden");
                    //     missingFields.push("Service");

                    // }

                    if (selectedServices.length === 0) {

                        $("#service-error").removeClass("hidden");
                        missingFields.push("Service");

                    }

                    let totalTime = 0;
                    selectedServices.forEach(function(serviceId) {
                        let serviceCard = $('.service-card[data-id="' + serviceId + '"]');
                        let time = parseFloat(serviceCard.find('.service-time').data('time')) || 0;
                        totalTime += time;
                    });
                    $('#min_time').val(totalTime);


                }

                if ($(this).hasClass("show-preview")) {

                    if (!$("#selected_time").val()) {
                        $("#time-error").removeClass("hidden");
                        $('html, body').animate({
                            scrollTop: $("#time-error").offset().top - 60
                        }, 200);
                        missingFields.push("Select Time");
                    } else {

                        let serviceIds = $('#selected_services').val();
                        let serviceNames = [];
                        let serviceList = [];

                        let total = 0;

                        let count = 1;


                        // Ensure it's not empty
                        if (serviceIds) {
                            // Split by comma into array
                            let idsArray = serviceIds.split(',').map(id => id.trim()).filter(id => id !==
                                '');


                            // Create array for names


                            // Loop through each id and get the name
                            idsArray.forEach(id => {
                                let card = $('.service-card[data-id="' + id + '"]');
                                let name = card.data('name');

                                // find visible price
                                let price = card.find('.service-price:not(.hidden)').text().trim();
                                //parse float time if not then 0


                                if (name && price) {
                                    serviceList.push(`${count}. ${name} ${price}`);
                                    count++;
                                }
                                total += parseFloat(price.replace('$', ''));
                            });
                        }




                        // $('.service-price[data-id="' + id + '"]').not(".hidden").each(function() {
                        //     let amount = parseFloat($(this).text().replace('$', '').trim());
                        //     if (!isNaN(amount)) total += amount;
                        // });

                        $('#amount').val(total.toFixed(0));

                        $('#previewTotal').text('$' + total.toFixed(2));
                        $('#previewCarMaker').text($('#car_maker').val());
                        $('#previewCarModel').text($('#car_model').val());
                        $('#previewCarSize').text($('#size').text());
                        $('#previewCarNumber').text($('#car_number').val());
                        $('#previewName').text($('#full_name').val());
                        $('#previewPhone').text($('#phone').val());
                        $('#previewEmail').text($('#email').val());
                        $('#previewService').html(serviceList.join("<br>"));
                        $('#previewDate').text($('#selected_day').val());
                        $('#previewTime').text($('#selected_time').val());

                        $('#previewNotes').text($('#notes').val());

                        $('#previewModal').removeClass('hidden').addClass('flex');

                        $('#editBtn').click(function() {
                            $('#previewModal').addClass('hidden').removeClass('flex');
                        });


                    }
                }

                if (missingFields.length > 0) {
                    $.toast('error', {
                        message: "Please fill the following fields:\n- " + missingFields.join(
                            "\n- "),
                        duration: 4000,
                    });
                    return; // Stop navigation
                } else {


                    if ($(this).hasClass('cancel-button') && step == 1) {

                        $('.step-element-' + (step + 1)).removeClass(
                            'bg-gradient-to-r from-[--third] to-[--second] text-white').addClass(
                            'bg-color-primary text-color-primary');
                        $('#progressBar').css('transform', 'translateX(' + ((-2) * 33.33) + '%)');


                    } else if ($(this).hasClass('cancel-button') && step == 2) {

                        $('.step-element-' + (step + 1)).removeClass(
                            'bg-gradient-to-r from-[--third] to-[--second] text-white').addClass(
                            'bg-color-primary text-color-primary');
                        $('#progressBar').css('transform', 'translateX(' + ((-1) * 33.33) + '%)');
                    } else {

                        if (step == 2) {
                            loadSlotDetails($('#car_maker').val(), $('#car_model').val(), $('#car_number')
                                .val());
                        }

                        $('.step-element-' + step).addClass(
                            'bg-gradient-to-r from-[--third] to-[--second] text-white').removeClass(
                            'bg-color-primary text-color-primary');
                        $('#progressBar').css('transform', 'translateX(' + ((step - 3) * 33.33) + '%)');
                    }

                    //scroll to top of form
                    $('html, body').animate({
                        scrollTop: $("#bookingForm").offset().top - 20
                    }, 200);


                    if ($(this).hasClass("show-preview")) {
                        $(".previewBtn").trigger("click");

                    }

                }

                // Show the target step
                $(".steps").addClass("hidden");
                $(".step-" + step).removeClass("hidden");
            });

        });
    </script>





    <script>
        $(document).ready(function() {

            const STORAGE_KEY = 'car_form_data';

            // Load saved data on page load
            let savedData = localStorage.getItem(STORAGE_KEY);
            if (savedData) {
                savedData = JSON.parse(savedData);

                CAR_MAKER = savedData.car_maker;
                CAR_MODEL = savedData.car_model;

                $('#car_maker').val(savedData.car_maker).trigger('change');
                $('#car_model').val(savedData.car_model);
                // $('#car_size').val(savedData.car_size);
                // $('#size').text(savedData.car_size);

                $('#car_number').val(savedData.car_number);
                $('#full_name').val(savedData.full_name);
                $('#phone').val(savedData.phone);
                $('#email').val(savedData.email);
            }

            // Save data on change / input
            $('input, select').on('input change', function() {

                let formData = {
                    car_maker: $('#car_maker').val(),
                    car_model: $('#car_model').val(),
                    car_size: $('#car_size').val(),
                    car_number: $('#car_number').val(),
                    full_name: $('#full_name').val(),
                    phone: $('#phone').val(),
                    email: $('#email').val()
                };

                localStorage.setItem(STORAGE_KEY, JSON.stringify(formData));
            });

        });
    </script>

    <script>
        $(document).ready(function() {


            // Load makers on page load
            $.ajax({
                url: "/get-car-makers",
                type: "GET",
                success: function(makers) {
                    $("#car_maker").empty().append('<option value="">Select Maker</option>');
                    makers.forEach(m => {
                        $("#car_maker").append(
                            `<option   value="${m.name}" data-id="${m.id}">${m.name}</option>`
                        );
                    });
                }
            });


            // Change event for maker → load models
            $("#car_maker").on("change", function() {

                let makerId = $(this).find(":selected").data("id"); // ✅ use ID for query

                $("#car_model").empty().append('<option>Loading...</option>');
                $("#size").text("");

                if (!makerId) {
                    $("#car_model").empty().append('<option>Select maker first</option>');
                    return;
                }

                $.ajax({
                    url: `/get-car-models/${makerId}`,
                    type: "GET",
                    success: function(models) {
                        $("#car_model").empty().append(
                            '<option value="">Select Model</option>');
                        models.forEach(model => {
                            $("#car_model").append(
                                `<option  value="${model.name}" data-size="${model.size}">
                            ${model.name}
                        </option>`
                            );
                        });
                    }
                });
            });

            // Show size on model select
            $("#car_model").on("change", function() {
                let size = $(this).find(":selected").data("size");
                $("#size").text(size ? size : "");
                $('#car_size').val(size ? size : "");
            });

        });
    </script>



    {{-- 
<script>
function loadSlots() {
    $.ajax({
        url: "{{ route('predictSlots') }}",
        type: 'POST',
        data: {
            booking_day_id: $('#booking_day_id').val(),
            service_minutes: $('#service_minutes').val(),
            _token: '{{ csrf_token() }}'
        },
        success: function (res) {

            $('#slots').html('');

            if (res.available_slots.length === 0) {
                $('#slots').html('<p class="text-red-500">No slots available</p>');
                return;
            }

            res.available_slots.forEach(slot => {
                $('#slots').append(`
                    <div class="p-2 border rounded mb-2">
                        ${slot.start_time} - ${slot.end_time}
                        <span class="text-green-600 ml-2">
                            Available: ${slot.remaining_capacity}
                        </span>
                    </div>
                `);
            });
        }
    });
}
</script> --}}




    <script>
        function loadSlotDetails(car_maker, car_model, car_number) {


            $.get("{{ route('booking.history') }}", {
                    car_maker: car_maker,
                    car_model: car_model,
                    car_number: car_number
                })
                .done(function(res) {

                    let html = `
   
        <!-- HISTORY TITLE -->
        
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

                    $('#detailsContent').html(html);

                    $('#detailsModal').removeClass('hidden');


                })
                .fail(function() {
                    // toast('Failed to load details', 'error');
                });
        }
    </script>
<script>
    $('#bookingForm').validate({
        submitHandler: function (form) {

            // Show loader
            $('#submitLoader')
                .removeClass('hidden')
                .addClass('flex');

            // Optional: disable submit button
            $('#previewSubmitBtn').prop('disabled', true);

            // Submit the form
            form.submit();
        }
    });
</script>


@endsection
