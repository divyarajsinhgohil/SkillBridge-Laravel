@extends('layouts.admin')
@section('title','Admin overview') @section('page-heading','Overview')
@section('content')
<dl class="figures">
    <div @class(['needs-you' => $stats['pending_skills'] > 0])><dt>Skills awaiting approval</dt><dd>{{ number_format($stats['pending_skills']) }}</dd></div>
    <div><dt>Requests waiting for a reply</dt><dd>{{ number_format($stats['pending']) }}</dd></div>
    <div><dt>Skills on the board</dt><dd>{{ number_format($stats['skills']) }}</dd></div>
    <div><dt>Members</dt><dd>{{ number_format($stats['users']) }}</dd></div>
    <div><dt>Categories</dt><dd>{{ number_format($stats['categories']) }}</dd></div>
</dl>
<div class="twin">
    <section class="panel"><div class="panel__head"><h2>Latest listings</h2><a class="link" href="{{ route('admin.skills.index') }}">Manage <x-icon name="arrow-right"/></a></div>
        @foreach($latestSkills as $skill)
        <div class="row"><span class="thumb paper-{{ $skill->category->paper() }}">@if($skill->image)<img src="{{ $skill->image }}" alt="" loading="lazy" onerror="this.remove()">@endif</span>
            <div class="row__main"><a href="{{ route('admin.skills.edit',$skill) }}"><strong>{{ $skill->title }}</strong></a><p>by {{ $skill->user->name }}</p></div>
            <x-status :value="$skill->is_active ? 'accepted' : 'pending'">{{ $skill->is_active ? 'Live' : 'Pending approval' }}</x-status></div>
        @endforeach
    </section>
    <section class="panel"><div class="panel__head"><h2>New members</h2><a class="link" href="{{ route('admin.users.index') }}">View all <x-icon name="arrow-right"/></a></div>
        @foreach($latestUsers as $user)
        <div class="row"><x-avatar :user="$user"/><div class="row__main"><a href="{{ route('admin.users.edit',$user) }}"><strong>{{ $user->name }}</strong></a><p>{{ $user->email }}</p></div>
            @if($user->role === 'admin')<x-status value="completed">Admin</x-status>@endif<time>{{ $user->created_at->diffForHumans() }}</time></div>
        @endforeach
    </section>
</div>
@endsection
