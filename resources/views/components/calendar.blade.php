<div class="md:grid md:grid-cols-7 flex flex-wrap justify-center gap-3">
    @foreach ($calendarDays as $day)
        @php
            $info = $days[$day['full']] ?? null;
            $status = $info->status ?? 'green';
            // $bgClass = match ($status) {
            //     'blue' => 'bg-blue-50',
            //     'green' => 'bg-green-50',
            //     'yellow' => 'bg-yellow-50',
            //     default => 'bg-red-50 opacity-60 pointer-events-none'
            // };

            $bgClass = (!$info || $status === 'green')?'bg-green-50' :'bg-red-50 opacity-60 pointer-events-none';
            // if date is less than today, make it red
            $bgClass = $day['full'] < today()->format('Y-m-d') ? 'bg-red-50 opacity-60 pointer-events-none' : $bgClass;

           
        @endphp

        <div class="calendar-day border rounded-lg p-3 text-center cursor-pointer {{ $bgClass }}"
             data-date="{{ $day['full'] }}" >
            <div class="font-medium">{{ $day['day'] }}</div>
            <div class="text-xs mt-2 text-gray-600">
                @if($status === 'green')
                   Open
                @elseif($status === 'red')
                   Close
                @else
                    {{-- {{ $info->available_slots ?? 0 }} slots --}}
                @endif
            </div>
        </div>
    @endforeach
</div>
