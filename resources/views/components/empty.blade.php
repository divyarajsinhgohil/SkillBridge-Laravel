{{-- An unused flyer: the empty state for every list in the app. --}}
@props(['title', 'href' => null, 'action' => null])
<div {{ $attributes->merge(['class' => 'blank']) }}>
    <div class="blank__sheet">
        <h3>{{ $title }}</h3>
        <p>{{ $slot }}</p>
        @if($href)<a class="btn btn--pen" href="{{ $href }}">{{ $action }} <x-icon name="arrow-right"/></a>@endif
    </div>
    <div class="blank__tabs" aria-hidden="true">@for($i = 0; $i < 9; $i++)<span></span>@endfor</div>
</div>
