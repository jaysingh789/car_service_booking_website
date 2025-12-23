@props(['status'])
@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600 w-full text-center']) }}>
        {{ $status }}
    </div>
@endif
