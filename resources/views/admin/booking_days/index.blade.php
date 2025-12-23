@extends('admin.layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Manage Booking Days</h1>

    <a href="{{ route('admin.booking_days.create') }}"
        class="bg-blue-600 text-white px-4 py-2 rounded">
        + Add Booking Day
    </a>
</div>

@if(session('message'))
<div class="bg-green-200 text-green-800 px-4 py-2 rounded mb-4">
    {{ session('message') }}
</div>
@endif

<div class="bg-white shadow rounded overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-4 py-2 text-left">Day</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-left">Slots</th>
                <th class="px-4 py-2 text-left">Action</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($days as $day)
                <tr class="border-b">
                    <td class="px-4 py-3">{{ $day->date }}</td>

                    <td class="px-4 py-3">
                        @if($day->is_active)
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">
                                Active
                            </span>
                        @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">
                                Inactive
                            </span>
                        @endif
                    </td>
{{-- 
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.booking_times.index', $day->id) }}"
                            class="text-blue-600 underline">
                            Manage Slots
                        </a>
                    </td> --}}

                    <td class="px-4 py-3 flex gap-3">

                        <a href="{{ route('admin.booking_days.edit', $day->id) }}"
                            class="text-yellow-600 underline">
                            Edit
                        </a>

                        <form action="{{ route('admin.booking_days.destroy', $day->id) }}" method="POST"
                              onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 underline">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-500">
                        No booking days added yet.
                    </td>
                </tr>
            @endforelse

        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $days->links() }}
</div>

@endsection
