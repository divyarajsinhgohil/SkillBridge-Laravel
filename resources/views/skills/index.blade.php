@extends('layouts.app')
@section('title','Explore skills')
@section('content')
@php $active = $categories->firstWhere('id', (int) request('category')); @endphp
<form class="finder" method="GET" action="{{ route('skills.index') }}" data-finder>
    <div class="finder__head {{ $active ? 'paper-'.$active->paper() : 'paper-white' }}">
        <div class="wrap">
            <h1>{{ $active ? $active->name : 'Find something worth learning.' }}</h1>
            <p class="lead">{{ $active && $active->description ? $active->description : 'Browse practical skills offered by people who love what they do.' }}</p>
            <div class="finder__bar" role="search">
                <label class="finder__cell"><span>I want to learn</span><input name="q" value="{{ request('q') }}" placeholder="Try design or Python"></label>
                <label class="finder__cell"><span>City or location</span><input name="location" value="{{ request('location') }}" placeholder="e.g. Rajkot"></label>
                <button class="btn btn--pen" type="submit"><x-icon name="search"/> Search</button>
            </div>
            <fieldset class="chips"><legend class="sr">Subject</legend>
                <label class="chip"><input type="radio" name="category" value="" @checked(! request('category'))><span>Everything</span></label>
                @foreach($categories as $cat)
                <label class="chip paper-{{ $cat->paper() }}"><input type="radio" name="category" value="{{ $cat->id }}" @checked(request('category')==$cat->id)><span>{{ $cat->icon }} {{ $cat->name }}</span></label>
                @endforeach
            </fieldset>
        </div>
    </div>
    <div class="finder__tools"><div class="wrap">
        <p><strong>{{ $skills->total() }}</strong> {{ \Illuminate\Support\Str::plural('skill', $skills->total()) }} on the board</p>
        <label>Level<select name="level"><option value="">Any level</option>@foreach(['Beginner','Intermediate','Advanced'] as $level)<option @selected(request('level')===$level)>{{ $level }}</option>@endforeach</select></label>
        <label>Format<select name="mode"><option value="">Any format</option>@foreach(['Online'=>'Online','In person'=>'In person','Both'=>'Online or in person'] as $mode=>$label)<option value="{{ $mode }}" @selected(request('mode')===$mode)>{{ $label }}</option>@endforeach</select></label>
        <label>Sort<select name="sort"><option value="">Newest first</option><option value="popular" @selected(request('sort')==='popular')>Most requested</option><option value="rating" @selected(request('sort')==='rating')>Highest rated</option></select></label>
        <a class="link" href="{{ route('skills.index') }}">Reset</a>
        <a class="btn btn--line btn--sm finder__offer" href="{{ route('skills.create') }}"><x-icon name="plus"/> Offer a skill</a>
    </div></div>
</form>
<section class="board board--results"><div class="wrap">
    @if($skills->count())
        <div class="flyers">@foreach($skills as $skill) @include('partials.skill-card',['skill'=>$skill]) @endforeach</div>
        {{ $skills->links() }}
    @else
        <x-empty title="No skills found" :href="route('skills.index')" action="Show all skills">Try a different search or clear your filters.</x-empty>
    @endif
</div></section>
@endsection
