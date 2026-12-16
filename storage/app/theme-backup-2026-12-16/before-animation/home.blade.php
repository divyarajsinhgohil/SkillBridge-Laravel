@extends('layouts.app')
@section('title','Learn something. Teach something.')
@section('body-class','site--home')
@php
    $offer = auth()->check() ? route('skills.create') : route('register');
    $picks = $featuredSkills->sortByDesc('requests_count')->take(5)->values();
@endphp
@section('content')

{{-- 1. The wall --}}
<section class="hero">
    <div class="wrap hero__copy">
        <h1>What do you know worth sharing?</h1>
        <p>SkillBridge connects curious learners with people who can teach practical skills, from coding and design to music, languages and everything in between.</p>
        <form class="hero__search" action="{{ route('skills.index') }}" method="GET" role="search">
            <label for="hero-q">I want to learn</label>
            <input id="hero-q" name="q" placeholder="guitar, Python, English…" autocomplete="off">
            <button class="btn btn--canary" type="submit">Search <x-icon name="arrow-right"/></button>
        </form>
        <p class="hero__alt">Already good at something? <a href="{{ $offer }}">Offer your skill</a></p>
    </div>
    @if($featuredSkills->isNotEmpty())
    <div class="hero__wall">
        @foreach($featuredSkills->take(6) as $skill)
            <div class="pinned">@include('partials.skill-card',['skill'=>$skill,'compact'=>true])</div>
        @endforeach
    </div>
    @endif
</section>

{{-- 2. Subjects, set as an index --}}
<section class="subjects" id="community">
    <div class="wrap subjects__grid">
        <div class="subjects__intro">
            <h2>Small exchanges. Lasting growth.</h2>
            <p>Every profile is a chance to teach, learn and help someone move forward.</p>
            <dl class="tally">
                <div><dt>{{ \Illuminate\Support\Str::plural('member', $stats['members']) }}</dt><dd>{{ number_format($stats['members']) }}</dd></div>
                <div><dt>{{ \Illuminate\Support\Str::plural('skill', $stats['skills']) }} on the board</dt><dd>{{ number_format($stats['skills']) }}</dd></div>
                <div><dt>{{ \Illuminate\Support\Str::plural('subject', $stats['categories']) }}</dt><dd>{{ number_format($stats['categories']) }}</dd></div>
            </dl>
        </div>
        <ul class="subject-list">
            @foreach($categories as $category)
            <li class="paper-{{ $category->paper() }}"><a href="{{ route('skills.index',['category'=>$category->id]) }}">
                <span class="subject-list__name">{{ $category->name }}</span>
                <span class="subject-list__about">{{ $category->description }}</span>
                <span class="subject-list__count">{{ $category->skills_count }} {{ \Illuminate\Support\Str::plural('skill', $category->skills_count) }}</span>
            </a></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 3. The board --}}
<section class="board">
    <div class="wrap">
        <div class="head"><h2>Skills people are sharing</h2><p>A missing tab means someone has already asked to learn it.</p><a class="link" href="{{ route('skills.index') }}">See the whole board <x-icon name="arrow-right"/></a></div>
        <div class="board__grid">
            @foreach($picks as $skill)
                @include('partials.skill-card',['skill'=>$skill,'wide'=>$loop->first])
            @endforeach
            <a class="your-flyer" href="{{ $offer }}">
                <span class="your-flyer__sheet"><strong>Your skill goes here</strong><span>Write a title, pick a format, set the times that suit you.</span><em>Offer a skill <x-icon name="plus"/></em></span>
                <span class="your-flyer__tabs" aria-hidden="true">@for($i=0;$i<13;$i++)<i></i>@endfor</span>
            </a>
        </div>
    </div>
</section>

{{-- 4. How it works: one flyer, three moments --}}
<section class="how" id="how-it-works">
    <div class="wrap how__grid">
        <div class="how__stage" data-stage data-step="1" aria-hidden="true">
            <div class="demo paper-salmon">
                <div class="demo__sheet"><span>Music</span><b>Acoustic guitar from zero</b><img src="{{ asset('images/guitar-hands.jpg') }}" alt="" loading="lazy"></div>
                <div class="demo__tabs">@for($i=0;$i<6;$i++)<span class="tab {{ $i===3?'demo__tab':'' }}"><b>Guitar</b><i>Online</i></span>@endfor</div>
                <svg class="demo__ring" viewBox="0 0 300 120" fill="none"><path pathLength="1" d="M170 10C92 0 14 22 10 60c-4 40 78 52 150 49 76-3 134-24 130-58C286 18 214 6 118 16"/></svg>
            </div>
            <div class="demo__note"><b>Your request</b><span>I have an old acoustic at home and zero experience. Could we start with three chords?</span></div>
            <div class="demo__chat"><span class="status status--accepted">Accepted</span><p>Three chords is a great place to start. Thursday evening?</p><p class="is-me">Thursday works.</p></div>
        </div>
        <div class="how__steps">
            <h2>Learn in a way that feels human</h2>
            <p class="lead">No courses to finish. No algorithms to please. Just useful skills and people.</p>
            <ol>
                <li data-step-trigger="1"><h3>Find a skill</h3><p>Search real skills offered by people in your community or online.</p></li>
                <li data-step-trigger="2"><h3>Send a request</h3><p>Tell the teacher what you want to learn and what you're hoping to build.</p></li>
                <li data-step-trigger="3"><h3>Start learning</h3><p>Connect, share knowledge and turn one conversation into real progress.</p></li>
            </ol>
        </div>
    </div>
</section>

{{-- 5. Two papers, one photograph --}}
<section class="span" id="why-skillbridge">
    <h2 class="span__title"><span>Teach what you know.</span><span>Learn what you don’t.</span></h2>
    <div class="span__photo"><img src="{{ asset('images/teach-and-learn.jpg') }}" alt="Two people at a kitchen counter, one showing the other how to cook" loading="lazy" width="1800" height="1199"></div>
    <div class="span__sides">
        <div class="span__side">
            <p class="span__lead">You do not need to know everything to help. Your experience can be someone else’s starting point.</p>
            <ul>
                <li><b>Share what you know</b>Create a skill listing and set your availability.</li>
                <li><b>Connect with a learner</b>Review requests and agree on a useful session.</li>
                <li><b>Keep building</b>Track progress and exchange feedback after learning.</li>
            </ul>
            <a class="btn btn--toner" href="{{ $offer }}">Offer your skill <x-icon name="arrow-right"/></a>
        </div>
        <div class="span__side">
            <p class="span__lead">There is more than one way to grow. SkillBridge makes it easier to find people, make a plan and keep learning.</p>
            <ul>
                <li><b>Discover people</b>Browse by topic, level, learning format and location.</li>
                <li><b><a href="{{ auth()->check() ? route('advanced.recommendations') : route('register') }}">Find your next step</a></b>Get suggestions shaped by what you save and request.</li>
                <li><b><a href="{{ auth()->check() ? route('advanced.progress') : route('register') }}">Make progress visible</a></b>Track goals, book sessions and collect feedback.</li>
            </ul>
            <a class="btn btn--toner" href="{{ route('skills.index') }}">Explore skills <x-icon name="arrow-right"/></a>
        </div>
    </div>
</section>
@endsection

@section('closing')
<div class="closing">
    <h2>Know something useful? Someone wants to learn it.</h2>
    <a class="btn btn--pen btn--lg" href="{{ $offer }}">{{ auth()->check() ? 'Offer a skill' : 'Create your free profile' }} <x-icon name="arrow-right"/></a>
</div>
@endsection
