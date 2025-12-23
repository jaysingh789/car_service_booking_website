@extends('admin.layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Manage Time Slots</h1>

{{-- Add Slot --}}
<form method="POST" action="{{ route('time-slots.store') }}" class="flex gap-4 mb-6">
    @csrf
    <input type="time" name="time" class="border p-2 rounded">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Add</button>
</form>

<table class="min-w-full bg-white border rounded-xl">
    <tr class="border-b">
        <th class="p-3 text-left">Time</th>
        <th class="p-3 text-left">Active</th>
        <th class="p-3 text-left">Actions</th>
    </tr>

    @foreach ($slots as $slot)
        <tr class="border-b">
            <td class="p-3">{{ $slot->time }}</td>
            <td class="p-3">{{ $slot->active ? "Active" : "Disabled" }}</td>
            <td class="p-3 flex gap-3">
                <form method="POST" action="{{ route('time-slots.destroy', $slot->id) }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach

</table>
@endsection
