@props(['value'])
<span {{ $attributes->merge(['class' => "status status--$value"]) }}>{{ $slot->isEmpty() ? ucfirst($value) : $slot }}</span>
