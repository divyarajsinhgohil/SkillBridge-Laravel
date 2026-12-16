@extends('layouts.account')
@section('title','Availability & bookings')
@section('heading','Availability and bookings')
@section('intro','Publish your open time slots and manage session requests.')
@section('desk')
@include('partials.validation')
<div class="split split--flip">
    <aside class="split__side">
        <form class="panel stack" method="POST" action="{{ route('advanced.availability.store') }}">@csrf
            <h2>Add a time slot</h2>
            <label class="field">Starts at<input type="datetime-local" name="starts_at" min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" required value="{{ old('starts_at') }}"></label>
            <label class="field">Ends at<input type="datetime-local" name="ends_at" required value="{{ old('ends_at') }}"></label>
            <label class="field">Format<select name="mode" required><option>Online</option><option @selected(old('mode')==='In person')>In person</option></select></label>
            <label class="field">Location, if in person<input name="location" maxlength="160" value="{{ old('location') }}"></label>
            <button class="btn btn--pen btn--full"><x-icon name="plus"/> Add time slot</button>
        </form>
    </aside>
    <div class="split__main">
        <section class="panel"><div class="panel__head"><h2>Bookings</h2></div>
            @forelse($bookings as $booking)
            @php $teaching = $booking->teacher_id === auth()->id(); @endphp
            <div class="row">
                <span class="slot__day"><b>{{ $booking->slot->starts_at->format('j') }}</b>{{ $booking->slot->starts_at->format('M') }}</span>
                <div class="row__main"><strong>{{ $booking->topic }}</strong><p>{{ $booking->slot->starts_at->format('l, g:i A') }}, {{ $teaching ? 'teaching '.$booking->learner->name : 'learning with '.$booking->teacher->name }}</p>@if($booking->skill)<p>{{ $booking->skill->title }}</p>@endif @if($booking->notes)<p>{{ $booking->notes }}</p>@endif</div>
                <x-status :value="$booking->status"/>
                @if($teaching && $booking->status==='pending')
                <div class="row__actions">
                    <form method="POST" action="{{ route('advanced.bookings.update',$booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button class="btn btn--line btn--sm">Cancel</button></form>
                    <form method="POST" action="{{ route('advanced.bookings.update',$booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="confirmed"><button class="btn btn--pen btn--sm">Confirm</button></form>
                </div>
                @elseif($teaching && $booking->status==='confirmed')
                <form method="POST" action="{{ route('advanced.bookings.update',$booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="completed"><button class="btn btn--pen btn--sm">Mark completed</button></form>
                @endif
            </div>
            @empty<p class="quiet">No bookings yet.</p>@endforelse
        </section>
        <section class="panel"><div class="panel__head"><h2>Your slots</h2></div>
            @forelse($slots as $slot)
            <div class="row">
                <span class="slot__day"><b>{{ $slot->starts_at->format('j') }}</b>{{ $slot->starts_at->format('M') }}</span>
                <div class="row__main"><strong>{{ $slot->starts_at->format('l, g:i A') }} to {{ $slot->ends_at->format('g:i A') }}</strong><p>{{ $slot->mode }}{{ $slot->location ? ', '.$slot->location : '' }}</p></div>
                @if($slot->booking)<x-status :value="$slot->booking->status">Booked, {{ $slot->booking->status }}</x-status>
                @else<x-status :value="$slot->is_available ? 'accepted' : 'rejected'">{{ $slot->is_available ? 'Open' : 'Unavailable' }}</x-status>
                <form method="POST" action="{{ route('advanced.availability.destroy',$slot) }}">@csrf @method('DELETE')<button class="icon-btn" aria-label="Remove slot" title="Remove slot"><x-icon name="trash"/></button></form>@endif
            </div>
            @empty<p class="quiet">No availability slots added yet.</p>@endforelse
        </section>
    </div>
</div>
@endsection
