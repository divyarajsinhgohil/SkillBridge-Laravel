@extends('layouts.account')
@section('title','Learning progress')
@section('heading','Learning progress')
@section('intro','Track goals and notes for skills you want to learn.')
@section('desk')
@include('partials.validation')
@if($progress->count())
<div class="tracks">
@foreach($progress as $item)
<article class="track paper-{{ $item->skill->category->paper() }}" style="--done:{{ $item->progress_percent }}%">
    <div class="track__bar"><div><h2><a href="{{ route('skills.show',$item->skill) }}">{{ $item->skill->title }}</a></h2><p>{{ $item->skill->user->name }}. Target: {{ $item->target_date?->format('j M Y') ?? 'not set' }}</p></div><strong>{{ $item->progress_percent }}%</strong></div>
    @if($item->notes)<p class="track__notes">{{ $item->notes }}</p>@endif
    <details><summary>Update progress</summary>
        <form class="stack" method="POST" action="{{ route('advanced.progress.save',$item->skill) }}">@csrf @method('PUT')
            <label class="field">How far along are you? <output data-range-out>{{ $item->progress_percent }}%</output><input type="range" name="progress_percent" min="0" max="100" value="{{ $item->progress_percent }}" data-range></label>
            <label class="field">Notes<textarea name="notes" rows="2" maxlength="2000">{{ $item->notes }}</textarea></label>
            <label class="field">Target date<input type="date" name="target_date" min="{{ now()->toDateString() }}" value="{{ $item->target_date?->toDateString() }}"></label>
            <div class="actions"><button class="btn btn--pen" type="submit">Save progress</button></div>
        </form></details>
</article>
@endforeach
</div>
@else<x-empty title="Start tracking your learning" :href="route('skills.index')" action="Find a skill">Open a skill and choose “Track your progress” to add it here.</x-empty>@endif
<h2 class="twin__title">Completed learning requests</h2>
@forelse($completedRequests as $req)
<article class="panel finished">
    <div><h3>{{ $req->skill->title }}</h3><p class="quiet">Taught by {{ $req->owner->name }}</p>
    <form method="POST" action="{{ route('advanced.certificates.issue',$req) }}">@csrf<button class="btn btn--line btn--sm"><x-icon name="medal" size="18"/> Issue certificate</button></form></div>
    @if(!$req->review)
    <form class="stack" method="POST" action="{{ route('advanced.reviews.store',$req) }}">@csrf
        <div class="pair"><label class="field">Rating<select name="rating" required><option value="">Choose</option>@foreach([5,4,3,2,1] as $n)<option value="{{ $n }}">{{ $n }} out of 5</option>@endforeach</select></label>
        <label class="field">Title (optional)<input name="title" maxlength="120"></label></div>
        <label class="field">Your review<textarea name="comment" rows="3" maxlength="1500" required placeholder="Share your experience"></textarea></label>
        <div class="actions"><button class="btn btn--pen btn--sm">Submit review</button></div>
    </form>
    @else<p class="quiet">You reviewed this one. Thank you.</p>@endif
</article>
@empty<p class="quiet">No completed requests yet. Once a teacher marks a request completed, you can review it and request a certificate.</p>@endforelse
@endsection
