@props(['status'])
@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-red-600 w-full text-center']) }}>
        {{ $status }}
    </div>
@endif
