@extends('layouts.account')
@section('title','My space')
@section('heading','Hey, '.\Illuminate\Support\Str::before($user->name,' '))
@section('intro',"Here's what is happening with your skills and learning requests.")
@section('head-action')<a class="btn btn--pen" href="{{ route('skills.create') }}"><x-icon name="plus"/> Offer a skill</a>@endsection
@section('desk')
<div class="split">
    <div class="split__main">
        <section class="panel">
            <div class="panel__head"><h2>People want to learn</h2><a class="link" href="{{ route('my-space') }}">All requests <x-icon name="arrow-right"/></a></div>
            @forelse($received as $req)
            <div class="row">
                <x-avatar :user="$req->requester"/>
                <div class="row__main"><strong>{{ $req->requester->name }}</strong> wants to learn <strong>{{ $req->skill->title }}</strong><p>{{ \Illuminate\Support\Str::limit($req->message,110) }}</p></div>
                @if($req->status==='pending')
                <form method="POST" action="{{ route('requests.update',$req) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="accepted"><button class="btn btn--pen btn--sm"><x-icon name="check" size="18"/> Accept</button></form>
                @else<x-status :value="$req->status"/>@endif
            </div>
            @empty<p class="quiet">No incoming requests yet.</p>@endforelse
        </section>
        <section class="panel">
            <div class="panel__head"><h2>Your flyers</h2><a class="link" href="{{ route('skills.create') }}">Add a skill <x-icon name="plus"/></a></div>
            @forelse($mySkills as $skill)
            <div class="row">
                <span class="thumb paper-{{ $skill->category->paper() }}">@if($skill->image)<img src="{{ $skill->image }}" alt="" loading="lazy" onerror="this.remove()">@endif</span>
                <div class="row__main"><a href="{{ route('skills.show',$skill) }}"><strong>{{ $skill->title }}</strong></a><p>{{ $skill->category->name }} · {{ $skill->level }}</p></div>
                @if($skill->is_active)<x-status value="accepted">On the board</x-status>@else<x-status value="pending">Awaiting approval</x-status>@endif
                <form action="{{ route('skills.destroy',$skill) }}" method="POST" onsubmit="return confirm('Remove this skill?')">@csrf @method('DELETE')<button class="icon-btn" aria-label="Remove {{ $skill->title }}" title="Remove"><x-icon name="trash"/></button></form>
            </div>
            @empty<x-empty title="Your first skill is waiting" :href="route('skills.create')" action="Create skill">Share something you know well and let the community discover it.</x-empty>@endforelse
        </section>
    </div>
    <aside class="split__side">
        <section class="id-card paper-{{ $user->paper() }}">
            <x-avatar :user="$user" size="lg"/>
            <h2>{{ $user->name }}</h2><p>{{ $user->location ?: 'SkillBridge member' }}</p>
            @unless($user->bio)<p class="id-card__tip">Add a short bio and the skills you want to learn. It makes for better matches.</p>@endunless
            <a class="link" href="{{ route('profile.edit') }}">Edit profile <x-icon name="arrow-right"/></a>
        </section>
        <section class="panel">
            <div class="panel__head"><h2>Your learning</h2></div>
            @forelse($sent as $req)
            <div class="row row--tight"><div class="row__main"><a href="{{ route('skills.show',$req->skill) }}"><strong>{{ $req->skill->title }}</strong></a><p>with {{ $req->owner->name }}</p></div><x-status :value="$req->status"/></div>
            @empty<p class="quiet">You haven't requested a skill yet. <a class="link" href="{{ route('skills.index') }}">Find something to learn</a></p>@endforelse
        </section>
    </aside>
</div>
@endsection
