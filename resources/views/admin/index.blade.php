@extends('admin.layouts.app')
@section('content')
    <div class="main  max-h-full  mx-auto p-4 overflow-y-scroll bg-color-primary">

        <div class="bg-[var(--first)] relative  sm:rounded-lg md:p-8 p-4">
            <div class="page-heading flex justify-between">
                <h2 class="md:text-3xl text-2xl text-center font-bold heading text-logo-color-primary">Welcome <span
                        class=" text-logo-color-secondary">{{ Auth::guard('admin')->user()->name }}</span></h2>
            </div>

            <div class="content  mt-10">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

                    <div class="bg-white shadow-md rounded-xl p-5 flex flex-col justify-between">
                        <p class="text-gray-500 text-sm">Upcoming Bookings</p>
                        <h2 class="text-3xl font-bold text-blue-600">{{ $upcomingCount }}</h2>
                    </div>

                    <div class="bg-white shadow-md rounded-xl p-5">
                        <p class="text-gray-500 text-sm">Pending Approval</p>
                        <h2 class="text-3xl font-bold text-yellow-500">{{ $pendingCount }}</h2>
                    </div>

                    <div class="bg-white shadow-md rounded-xl p-5">
                        <p class="text-gray-500 text-sm">Completed Jobs</p>
                        <h2 class="text-3xl font-bold text-green-600">{{ $completedCount }}</h2>
                    </div>

                    <div class="bg-white shadow-md rounded-xl p-5">
                        <p class="text-gray-500 text-sm">Rejected / Cancelled</p>
                        <h2 class="text-3xl font-bold text-red-500">{{ $rejectedCount }}</h2>
                    </div>

                </div>


                <!-- 2 Column Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


                    <!-- Left: Upcoming Bookings -->
                    <div class="col-span-2 bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Upcoming Bookings</h2>


                       <table class="w-full bg-gray-100 text-gray-600">
                         <tbody>
                            @forelse ($upcomingBookings as $b)
                                <tr class="border-t border-white">
                                    <td class="p-2">{{ $b->full_name }}</td>
                                    <td class="p-2">{{ $b->booking_day }}</td>
                                    <td class="p-2">{{ $b->booking_time }}</td>
                                    <td class="p-2">{{ $b->services }}</td>

                                    <td class="p-2">
                                        @if ($b->status == 'confirmed')
                                            <span class="text-green-600 font-medium">Confirmed</span>
                                        @elseif($b->status == 'pending')
                                            <span class="text-yellow-600 font-medium">Pending</span>
                                        @elseif($b->status == 'completed')
                                            <span class="text-blue-600 font-medium">Completed</span>
                                        @else
                                            <span class="text-red-600 font-medium">Cancelled</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="p-4 text-center text-gray-500" colspan="5">No upcoming bookings found.</td>
                                </tr>
                            @endforelse
                        </tbody>

                       </table>
                    </div>


                    <!-- Right: Quick Actions -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h2>


                        <div class="space-y-4">
                            <a href="{{ route('booking') }}"
                                class="block bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700">Create
                                New Booking</a>
                            <a href="{{ route('admin.service') }}"
                                class="block bg-green-600 text-white text-center py-2 rounded-lg hover:bg-green-700">Manage
                                Services</a>
                            <a href="{{ route('admin.bookings.calendar') }}"
                                class="block bg-yellow-500 text-white text-center py-2 rounded-lg hover:bg-yellow-600">View
                                Calendar</a>
                        </div>
                    </div>


                </div>



            </div>


        </div>
    </div>


@endsection