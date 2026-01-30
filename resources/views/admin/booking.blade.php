@extends('admin.layouts.app')
@section('content')
    <div class="main mx-auto p-4 w-full">
        <div class="section md:mt-8 mt-5 relative overflow-y-visible bg-white sm:rounded-lg ">
            <form action="{{ route('admin.bookings') }}" method="get" class="flex justify-between p-4 py-8 flex-wrap gap-1"
                id="searchForm">
                <div class="flex gap-5">
                    <h2 class="md:text-3xl text-xl text-start font-semibold heading text-gray-800">All <span
                            class=" text-logo-color-secondary opacity-90">Bookings</span></h2>
                    <select name="perPage" onchange="this.form.submit()" class="p-2 border sm:w-20 rounded-lg  bg-gray-50">
                        <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                        <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                        <option value="all" {{ request('perPage') == 'all' ? 'selected' : '' }}>All</option>
                    </select>
                </div>
                <div class="flex flex-wrap">
                    <select class="rounded-lg md:rounded-r-none p-2   bg-gray-50" onchange="this.form.submit()"
                        name="status" id="">
                        <option {{ request('status') == null ? 'selected' : '' }} value="">&nbsp;&nbsp;All&nbsp;&nbsp;
                        </option>
                        <option {{ request('status') == 'pending' ? 'selected' : '' }} value="pending">
                            &nbsp;&nbsp;Pending&nbsp;&nbsp;</option>
                        <option {{ request('status') == 'confirmed' ? 'selected' : '' }} value="confirmed">
                            &nbsp;&nbsp;Confirmed&nbsp;&nbsp;</option>
                        <option {{ request('status') == 'completed' ? 'selected' : '' }} value="completed">
                            &nbsp;&nbsp;Completed&nbsp;&nbsp;</option>
                        <option {{ request('status') == 'cancelled' ? 'selected' : '' }} value="cancelled">
                            &nbsp;&nbsp;Cancelled&nbsp;&nbsp;</option>
                    </select>
                    <input name="search" class=" rounded-lg md:rounded-l-none md:border-l-0 rounded-r-none p-2 bg-gray-50"
                        type="search" onkeyup="if (event.key === 'Enter') this.form.submit()"
                        value="{{ request('search') }}" placeholder="Search client name">

                    <!-- Flatpickr Date Range -->
                    <div class="flex">
                        <input type="text" id="dateRange" name="date_range"
                            class="md:border-l-0 md:rounded-none rounded-lg p-2 bg-gray-50" placeholder="Select date range"
                            value="{{ request('date_range') }}">
                        <div id="flatpickr-buttons" class=""></div>
                    </div>

                </div>
            </form>
            <div class="w-full overflow-x-hidden">
                <div class="w-full overflow-x-auto">
                    <table class="min-w-[640px] w-full bg-white border border-[var(--fourth-color)] rounded-lg">
                        <!-- Table Header -->
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-start">No.</th>
                                <th class="py-3 px-6 text-start">Booking Date</th>
                                <th class="py-3 px-6 text-start">Car Number</th>
                                <th class="py-3 px-6 text-start">Car Maker / model</th>
                                <th class="py-3 px-6 text-start">Car Size</th>
                                <th class="py-3 px-6 text-start">Name</th>
                                <th class="py-3 px-6 text-start">Phone</th>
                                <th class="py-3 px-6 text-start">Email</th>
                                <th class="py-3 px-6 text-start">Customer Notes</th>
                                <th class="py-3 px-6 text-start">Admin Notes</th>
                                <th class="py-3 px-6 text-start">Service</th>
                                <th class="py-3 px-6 text-start">Status</th>
                                <th class="py-3 px-6 text-start">Action</th> <!-- Actions column -->
                            </tr>
                        </thead>
                        <!-- Table Body -->
                        <tbody class="text-gray-600 text-sm font-light">
                            <!-- Row 1 -->
                            @forelse($bookings as $booking)
                                <tr class="border-b border-[var(--fourth-color)] hover:bg-gray-50">
                                    <td class="py-3 px-6 text-start">
                                        {{ request('perPage') != 'all' ? $loop->iteration + ($bookings->currentPage() - 1) * $bookings->perPage() : $loop->iteration }}
                                    </td>
                                    <td class="py-3 px-6 text-start ">
                                        <p class="">
                                            <span class="whitespace-nowrap">
                                                {{ date('d M Y', strtotime($booking->booking_day)) }}</span>
                                            <span class="whitespace-nowrap"> {{ $booking->booking_time }}</span>
                                        </p>
                                    </td>

                                    <td class="py-3 px-6 text-start">
                                        {{ $booking->car_number }}
                                    </td>

                                    <td class="py-3 px-6 text-start">
                                        {{ $booking->car_maker }} / {{ $booking->car_model }}
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        {{ $booking->car_size }}
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        {{ $booking->full_name }}
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        {{ $booking->phone }}
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        {{ $booking->email }}
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        @if (!empty($booking->notes))
                                            <div class="relative inline-block">
                                                <!-- Indicator: icon + badge -->
                                                <button type="button"
                                                    class="note-toggle flex items-center gap-2 text-sm text-gray-600 hover:text-gray-800 focus:outline-none"
                                                    data-booking-id="{{ $booking->id }}" aria-expanded="false"
                                                    aria-controls="note-{{ $booking->id }}" title="View note">
                                                    <i class="fa-regular fa-comment-dots text-lg"></i>
                                                    <span class="text-xs text-gray-500">View</span>
                                                </button>

                                                <!-- Hidden note panel (initially hidden) -->
                                                <div id="note-{{ $booking->id }}"
                                                    class="note-panel hidden absolute z-50 mt-2 left-0 w-72 md:w-96 bg-white border rounded-lg shadow-lg p-3 text-sm text-gray-700"
                                                    role="region" aria-labelledby="note-{{ $booking->id }}-label">
                                                    <div class="flex justify-between items-start gap-2">
                                                        <strong id="note-{{ $booking->id }}-label"
                                                            class="text-sm">Note</strong>
                                                        <button type="button"
                                                            class="note-close text-gray-400 hover:text-gray-600"
                                                            aria-label="Close note">
                                                            <i class="fa-light fa-xmark"></i>
                                                        </button>
                                                    </div>

                                                    <p class="mt-2 whitespace-normal break-words">{{ $booking->notes }}</p>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-gray-300 italic">—</span>
                                        @endif
                                    </td>



                                      <td class="py-3 px-6 text-start">
                                
                                        @if (!empty($booking->timeSlot->note))
                                            <div class="relative inline-block">
                                                <!-- Indicator: icon + badge -->
                                                <button type="button"
                                                    class="note-toggle flex items-center gap-2 text-sm text-gray-600 hover:text-gray-800 focus:outline-none"
                                                    data-booking-id="{{ $booking->id }}{{ $booking->timeSlot->id }}" aria-expanded="false"
                                                    aria-controls="note-{{ $booking->id }}{{ $booking->timeSlot->id }}" title="View note">
                                                    <i class="fa-regular fa-comment-dots text-lg"></i>
                                                    <span class="text-xs text-gray-500">View</span>
                                                </button>

                                                <!-- Hidden note panel (initially hidden) -->
                                                <div id="note-{{ $booking->id }}{{ $booking->timeSlot->id }}"
                                                    class="note-panel hidden absolute z-50 mt-2 left-0 w-72 md:w-96 bg-white border rounded-lg shadow-lg p-3 text-sm text-gray-700"
                                                    role="region" aria-labelledby="note-{{ $booking->id }}{{ $booking->timeSlot->id }}-label">
                                                    <div class="flex justify-between items-start gap-2">
                                                        <strong id="note-{{ $booking->id }}{{ $booking->timeSlot->id }}-label"
                                                            class="text-sm">Note</strong>
                                                        <button type="button"
                                                            class="note-close text-gray-400 hover:text-gray-600"
                                                            aria-label="Close note">
                                                            <i class="fa-light fa-xmark"></i>
                                                        </button>
                                                    </div>

                                                    <p class="mt-2 whitespace-normal break-words">{{ $booking->timeSlot->note }}</p>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-gray-300 italic">—</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-6 text-start">
                                        {!! $booking->services_list !!}
                                    </td>

                                    <td class="py-3 px-6 text-start">

                                        <a href="javascript:void(0)" data-booking="{{ $booking->id }}"
                                            data-status="{{ $booking->status }}" data-tooltip-title=""
                                            title="Click to change status" class="openStatusModal">
                                            @if ($booking->status == 'pending')
                                                <span class="text-white bg-yellow-500 p-2 py-1 rounded-md">Pending</span>
                                            @elseif($booking->status == 'confirmed')
                                                <span class="text-white bg-green-500 p-2 py-1 rounded-md">Confirmed</span>
                                            @elseif($booking->status == 'completed')
                                                <span class="text-white bg-green-500 p-2 py-1 rounded-md">Completed</span>
                                            @else
                                                <span class="text-white bg-red-500 p-2 py-1 rounded-md">Cancelled</span>
                                            @endif
                                        </a>
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        <div class="flex justify-center space-x-2">
                                            <a title="Delete" href="javascript:void(0)" data-tooltip-title
                                                id="{{ $booking->id }}"
                                                class="text-gray-500 delete-btn  relative  hover:text-red-700 ">
                                                <i class="fa-light fa-trash-alt text-lg text-gray-600"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%">
                                        <p
                                            class="w-full col-span-full  text-center text-md p-4 mb-10 text-gray-400 uppercase">
                                            No bookings found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if (request('perPage') != 'all')
                        <div class="mt-4 p-2">
                            {{ $bookings->links() }}
                        </div>
                    @endif
                </div>
            </div>
            <!-- Link to Font Awesome (Use CDN) -->
        </div>
    </div>




    <div id="statusModal" class="z-[200] fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
        <div
            class="bg-color-primary   rounded-lg shadow-lg md:w-[50%] w-[90%] h-auto   p-2 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
            <div class="flex justify-between gap-5 items-center">
                <h2 class="text-2xl font-bold text-color-secondary ms-4">Change <span
                        class="text-logo-color-secondary">status</span>
                </h2>

                <div class="gap-2 flex">
                    <button id="" data-tooltip-title="" title="{{ __('close') }}"
                        class="closeStatusModal w-[40px] h-[40px] bg-color-third  text-color-third rounded-full text-sm flex justify-center items-center">
                        <i class="fa-light fa-circle-xmark text-xl"></i>
                    </button>
                </div>
            </div>

            <form action="{{ route('admin.bookings.updateStatus') }}" method="POST"
                class=" p-4 pb-10 flex justify-center flex-col  max-h-[65vh]">
                @csrf
                <div class="form-group w-full">
                    <input type="hidden" name="booking_id" value="" id="booking_id">
                    <div class="flex flex-col">
                        <label class="text-color-primary font-semibold text-md my-1" for="reason">Status</label>
                        <select id="status" required name="status"
                            class="my-1 outline-none text-color-third focus:outline-none focus:ring-0 bg-color-input border py-2 p-2 rounded-md border-[#C8D5E1]">
                            <option value="">-- Select --</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="completed">Completed</option>
                        </select>

                        @error('status')
                            <div class="alert text-red-500"> {{ $message }} </div>
                        @enderror
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="mt-6 flex justify-end gap-4">
                    <button type="button"
                        class="closeStatusModal bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
                        {{ __('cancel') }}
                    </button>
                    <button type="submit" class="confirm-btn action-button px-4 py-2 rounded">
                        {{ __('Submit') }}
                    </button>
                </div>

            </form>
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


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        // Open the modal when "Delete" button is clicked
        $('.delete-btn').on('click', function(e) {
            e.preventDefault();
            var id = $(this).attr('id');
            // Update the action attribute of the delete form
            var url = "{{ route('admin.bookings.destroy', ':data') }}";
            url = url.replace(':data', id);
            $('#delete-form').attr('action', url);
            $('.delete-modal').removeClass('hidden'); // Show modal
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

        $('.openStatusModal').on('click', function() {

            var id = $(this).data('booking');
            var status = $(this).data('status');

            $('#booking_id').val(id);
            $('#status').val(status);

            $('#statusModal').fadeIn();
        })

        // Close the modal
        $('.closeStatusModal').on('click', function() {
            $('#statusModal').fadeOut();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#dateRange", {
                mode: "range", // Enable date range selection
                dateFormat: "d-m-Y", // Set the date format
                defaultDate: ("{{ request('date_range') ? request('date_range') : '' }}".split(
                'to')), // Split into array
                onClose: function(selectedDates, dateStr) {
                    if (dateStr) {
                        // document.querySelector('#dateRange').value = dateStr.replace(" to ", "/");
                        document.querySelector('#searchForm').submit();
                    }
                },
                onReady: function() {
                    // Add "All" button dynamically
                    const flatpickrInstance = this; // Reference to the Flatpickr instance
                    const allButton = document.createElement('button');
                    allButton.type = 'button';
                    allButton.textContent = 'All time';
                    allButton.className =
                        ' p-2  action-button  rounded-lg rounded-l-none text-gray-600 ';
                    allButton.onclick = function() {
                        // Clear date range and submit the form
                        flatpickrInstance.clear();
                        document.querySelector('#dateRange').value = ''; // Clear input value
                        document.querySelector('#searchForm').submit(); // Submit form
                    };
                    // Append the button to the Flatpickr container or your custom container
                    document.getElementById('flatpickr-buttons').appendChild(allButton);
                }
            });
        });
    </script>

    <script>
        (function() {
            // Toggle open/close for clicked note indicator
            document.addEventListener('click', function(e) {
                // Open
                const toggle = e.target.closest('.note-toggle');
                if (toggle) {
                    const id = toggle.dataset.bookingId;
                    const panel = document.getElementById('note-' + id);

                    // close any other open panels first
                    document.querySelectorAll('.note-panel:not(.hidden)').forEach(p => {
                        p.classList.add('hidden');
                        const btn = document.querySelector('.note-toggle[aria-controls="' + p.id +
                        '"]');
                        if (btn) btn.setAttribute('aria-expanded', 'false');
                    });

                    // toggle selected
                    const isHidden = panel.classList.contains('hidden');
                    if (isHidden) {
                        panel.classList.remove('hidden');
                        toggle.setAttribute('aria-expanded', 'true');
                    } else {
                        panel.classList.add('hidden');
                        toggle.setAttribute('aria-expanded', 'false');
                    }

                    // prevent the click from bubbling to document and immediately closing
                    e.stopPropagation();
                    return;
                }

                // Close when clicking close button inside panel
                const closeBtn = e.target.closest('.note-close');
                if (closeBtn) {
                    const panel = closeBtn.closest('.note-panel');
                    if (panel) {
                        panel.classList.add('hidden');
                        const toggleBtn = document.querySelector('.note-toggle[aria-controls="' + panel.id +
                            '"]');
                        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
                    }
                    return;
                }

                // Close panels when clicking outside
                if (!e.target.closest('.note-panel') && !e.target.closest('.note-toggle')) {
                    document.querySelectorAll('.note-panel:not(.hidden)').forEach(p => {
                        p.classList.add('hidden');
                        const btn = document.querySelector('.note-toggle[aria-controls="' + p.id +
                        '"]');
                        if (btn) btn.setAttribute('aria-expanded', 'false');
                    });
                }
            });

            // Optional: close panels on ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.note-panel:not(.hidden)').forEach(p => {
                        p.classList.add('hidden');
                        const btn = document.querySelector('.note-toggle[aria-controls="' + p.id +
                        '"]');
                        if (btn) btn.setAttribute('aria-expanded', 'false');
                    });
                }
            });
        })();
    </script>
@endsection
