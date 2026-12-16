@extends('layouts.account')
@section('title','Requests')
@section('heading','Learn. Share. Grow together.')
@section('intro',"Keep track of the skills you're learning, requests you've received, and the people you're connecting with.")
@section('head-action')<a class="btn btn--pen" href="{{ route('skills.create') }}"><x-icon name="plus"/> Offer a skill</a>@endsection
@section('desk')
@include('partials.validation')
<dl class="figures">
    <div><dt>Waiting for your reply</dt><dd>{{ $pendingReceived }}</dd></div>
    <div><dt>Requests received</dt><dd>{{ $receivedRequests->count() }}</dd></div>
    <div><dt>Skills you're learning</dt><dd>{{ $acceptedSent }}</dd></div>
    <div><dt>Learning completed</dt><dd>{{ $completedSent }}</dd></div>
    <div><dt>Skills shared</dt><dd>{{ auth()->user()->skills()->count() }}</dd></div>
</dl>
<div class="twin">
    <section>
        <h2 class="twin__title">Incoming requests</h2>
        @forelse($receivedRequests as $request)
        <article class="slip">
            <header><x-avatar :user="$request->requester"/><div><h3>{{ $request->requester->name }}</h3><p>wants to learn {{ $request->skill->title }}</p></div><x-status :value="$request->status"/></header>
            <p class="slip__message">{{ $request->message }}</p>
            <footer><time>{{ $request->created_at->diffForHumans() }}</time>
                @if($request->status === 'pending')
                <form method="POST" action="{{ route('requests.update', $request) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn btn--line btn--sm">Decline</button></form>
                <form method="POST" action="{{ route('requests.update', $request) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="accepted"><button class="btn btn--pen btn--sm"><x-icon name="check" size="18"/> Accept</button></form>
                @elseif($request->status === 'accepted')
                <form method="POST" action="{{ route('requests.update', $request) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="completed"><button class="btn btn--line btn--sm">Mark completed</button></form>
                <form method="POST" action="{{ route('messages.start', $request) }}">@csrf<button class="btn btn--pen btn--sm"><x-icon name="chat" size="18"/> Message</button></form>
                @endif
            </footer>
        </article>
        @empty<x-empty title="No incoming requests">When someone wants to learn one of your skills, their request will appear here.</x-empty>@endforelse
    </section>
    <section>
        <h2 class="twin__title">Skills you're learning</h2>
        @forelse($sentRequests as $request)
        <article class="slip">
            <header><x-avatar :user="$request->owner"/><div><h3><a href="{{ route('skills.show',$request->skill) }}">{{ $request->skill->title }}</a></h3><p>with {{ $request->owner->name }}@if($request->skill->category), {{ $request->skill->category->name }}@endif</p></div><x-status :value="$request->status"/></header>
            <p class="slip__message">{{ $request->message }}</p>
            <footer><time>Sent {{ $request->created_at->diffForHumans() }}</time>
                @if($request->status === 'accepted')
                <form action="{{ route('messages.start', $request) }}" method="POST">@csrf<button class="btn btn--pen btn--sm"><x-icon name="chat" size="18"/> Message</button></form>
                @elseif($request->status === 'completed')
                <a class="link" href="{{ route('advanced.progress') }}">Review and certificate <x-icon name="arrow-right"/></a>
                @endif
            </footer>
        </article>
        @empty<x-empty title="No learning requests yet" :href="route('skills.index')" action="Explore skills">Explore the SkillBridge community and find something new to learn.</x-empty>@endforelse
    </section>
</div>
@endsection
