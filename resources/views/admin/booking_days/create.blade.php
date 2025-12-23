@extends('admin.layouts.app')
@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-xl font-semibold mb-4">Create Booking Day</h2>

    <form action="{{ route('admin.booking_days.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm">Date</label>
                <input type="date" name="date" required class="border rounded p-2 w-full">
            </div>

            <div>
                <label class="block text-sm">Status</label>
                <select name="status" class="border rounded p-2 w-full">
                    <option value="blue">Blue (many)</option>
                    <option value="green">Green (few)</option>
                    <option value="yellow">Yellow (call)</option>
                    <option value="red">Red (no slots)</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Available slots (count)</label>
            <input type="number" name="available_slots" class="border rounded p-2 w-32" value="5">
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-2">Time slots (add one per line, HH:MM)</label>
            <textarea name="timeslots[]" rows="5" class="border rounded p-2 w-full" placeholder="09:00\n10:30\n13:00"></textarea>
            <p class="text-xs text-gray-500 mt-1">If status is red, leave empty.</p>
        </div>

        <div>
            <button class="px-4 py-2 bg-blue-600 text-white rounded">Create</button>
        </div>
    </form>
</div>
@endsection
