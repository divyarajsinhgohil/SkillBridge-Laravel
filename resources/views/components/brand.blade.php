{{-- A flyer with tear-off tabs that also reads as a bridge on its piers. One tab is already taken. --}}
@props(['href' => null])
<a {{ $attributes->merge(['class' => 'brand']) }} href="{{ $href ?? route('home') }}">
    <svg class="brand__mark" width="34" height="30" viewBox="0 0 34 30" fill="currentColor" aria-hidden="true"><path d="M0 0h34v30h-7V16.5h-2v4l-1.7-1.7-1.8 2.2-1.7-2-1.8 1.5v-4h-2V30H9V16.5H7V30H0z"/></svg>
    <span class="brand__name">SkillBridge</span>
</a>
