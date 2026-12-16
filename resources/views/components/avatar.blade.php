@props(['user', 'size' => 'md'])
@if($user->avatar)
<span {{ $attributes->merge(['class' => "avatar avatar--$size"]) }}><img src="{{ $user->avatar }}" alt="" loading="lazy" onerror="this.parentNode.textContent='{{ $user->initials() }}'"></span>
@else
<span {{ $attributes->merge(['class' => "avatar avatar--$size paper-".$user->paper()]) }} aria-hidden="true">{{ $user->initials() }}</span>
@endif
