@extends('layouts.app')
@section('title','Learn something. Teach something.')
@section('body-class','site--home')
@php
    $offer = auth()->check() ? route('skills.create') : route('register');
    $picks = $featuredSkills->sortByDesc('requests_count')->take(5)->values();
@endphp
@section('content')

{{-- 1. The wall --}}
<section class="hero" data-hero>
    <div class="wrap hero__copy">
        <h1>@foreach(explode(' ', 'What do you know worth sharing?') as $word)<span class="rise__word"><span style="--i:{{ $loop->index }}">{{ $word }}</span></span> @endforeach</h1>
        <p>SkillBridge connects curious learners with people who can teach practical skills, from coding and design to music, languages and everything in between.</p>
        <form class="hero__search" action="{{ route('skills.index') }}" method="GET" role="search">
            <label for="hero-q">I want to learn</label>
            <input id="hero-q" name="q" placeholder="guitar, Python, English…" data-type="guitar|Python|English|street photography" autocomplete="off">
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
            <h2 data-rise data-words>Small exchanges. Lasting growth.</h2>
            <p data-rise data-soft>Every profile is a chance to teach, learn and help someone move forward.</p>
            <dl class="tally" data-rise data-count>
                <div><dt>{{ \Illuminate\Support\Str::plural('member', $stats['members']) }}</dt><dd>{{ number_format($stats['members']) }}</dd></div>
                <div><dt>{{ \Illuminate\Support\Str::plural('skill', $stats['skills']) }} on the board</dt><dd>{{ number_format($stats['skills']) }}</dd></div>
                <div><dt>{{ \Illuminate\Support\Str::plural('subject', $stats['categories']) }}</dt><dd>{{ number_format($stats['categories']) }}</dd></div>
            </dl>
        </div>
        <ul class="subject-list" data-sweep>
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
        <div class="head"><h2 data-rise data-words>Skills people are sharing</h2><p data-rise data-soft>A missing tab means someone has already asked to learn it.</p><a class="link" href="{{ route('skills.index') }}">See the whole board <x-icon name="arrow-right"/></a></div>
        <div class="board__grid" data-land>
            @foreach($picks as $skill)
                @include('partials.skill-card',['skill'=>$skill,'wide'=>$loop->first])
            @endforeach
            <a class="your-flyer" href="{{ $offer }}">
                <span class="your-flyer__sheet"><strong data-words>Your skill goes here</strong><span>Write a title, pick a format, set the times that suit you.</span><em>Offer a skill <x-icon name="plus"/></em></span>
                <span class="your-flyer__tabs" aria-hidden="true">@for($i=0;$i<13;$i++)<i></i>@endfor</span>
            </a>
        </div>
    </div>
</section>

{{-- 4. How it works: one flyer, three moments. Scenes live in how.css, scroll logic in app.js --}}
<section class="how" id="how-it-works" data-how>
    <div class="wrap how__grid">
        <div class="how__stage" data-stage data-step="1" aria-hidden="true">
            @foreach([['sky','Lifestyle','Street photography'],['canary','Technology','Python automation'],['mint','Languages','Conversational English'],['amber','Design','Canva for small businesses']] as [$paper,$subject,$title])
            <div class="extra paper-{{ $paper }}"><p class="extra__sheet"><span>{{ $subject }}</span><b>{{ $title }}</b></p><p class="extra__tabs"></p></div>
            @endforeach
            <div class="demo paper-salmon">
                <div class="demo__sheet"><span>Music</span><b>Acoustic guitar from zero</b><img src="{{ asset('images/guitar-flyer.jpg') }}" alt="" decoding="async"></div>
                <div class="demo__tabs">@for($i=0;$i<6;$i++)<span class="tab {{ $i===2?'demo__tab':'' }}"><b>Guitar</b><i>Online</i></span>@endfor<i class="demo__stub"></i></div>
                <svg class="demo__ring" viewBox="0 0 300 120" fill="none"><path pathLength="1" d="M170 10C92 0 14 22 10 60c-4 40 78 52 150 49 76-3 134-24 130-58C286 18 214 6 118 16"/></svg>
                <div class="demo__note"><b>Your request</b>
                    @foreach(explode(' ', 'I have an old acoustic at home and zero experience. Could we start with') as $word)<i class="demo__word" style="--i:{{ $loop->index }}">{{ $word }}</i> @endforeach
                    <em class="demo__key"><i class="demo__word" style="--i:14">three</i> <i class="demo__word" style="--i:15">chords?</i><svg class="demo__under" viewBox="0 0 100 9" preserveAspectRatio="none" fill="none"><path pathLength="1" d="M2 5C24 1 44 8 66 4s24-2 32 1"/></svg></em>
                    <span class="demo__stamp">Accepted</span>
                </div>
                <div class="demo__chat"><span class="demo__typing"><i></i><i></i><i></i></span><p>Three chords is a great place to start. Thursday evening?</p><p class="is-me">Thursday works.</p></div>
            </div>
        </div>
        <div class="how__steps">
            <h2 data-rise data-words>Learn in a way that feels human</h2>
            <p class="lead" data-rise data-soft>No courses to finish. No algorithms to please. Just useful skills and people.</p>
            <ol>
                @foreach([['Find a skill','Search real skills offered by people in your community or online.'],['Send a request',"Tell the teacher what you want to learn and what you're hoping to build."],['Start learning','Connect, share knowledge and turn one conversation into real progress.']] as [$step,$text])
                <li data-rise data-step-trigger="{{ $loop->iteration }}"><h3 data-words>{{ $step }}</h3><p data-soft>{{ $text }}</p>
                    @unless($loop->last)
                    <svg class="trail" data-trail viewBox="0 0 120 260" preserveAspectRatio="xMinYMid meet" fill="none" aria-hidden="true">
                        <path class="trail__line" pathLength="1" d="{{ $loop->first ? 'M14 4C10 60 70 70 88 104c15 30-22 48-38 26-15-22 20-44 38-18 24 36-34 70-46 140' : 'M20 4c44 26 78 52 62 92-13 32-52 22-44-6 9-28 56-12 52 34-4 46-42 72-48 128' }}"/>
                        <path class="trail__head" pathLength="1" d="M24 232l18 22 22-18"/>
                    </svg>
                    @endunless
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- 5. Two papers, one photograph --}}
<section class="span" id="why-skillbridge">
    <h2 class="span__title" data-rise><span>Teach what you know.</span> <span>Learn what you don’t.</span></h2>
    <div class="span__photo" data-meet>
        {{-- the same photo twice, one half each, so the halves can come together --}}
        @foreach(['Two people at a kitchen counter, one showing the other how to cook', ''] as $alt)
        <picture class="span__half"><source media="(max-width: 900px)" srcset="{{ asset('images/teach-and-learn-split-small.jpg') }}"><img src="{{ asset('images/teach-and-learn-split.jpg') }}" alt="{{ $alt }}" loading="lazy" decoding="async" width="1440" height="959"></picture>
        @endforeach
    </div>
    <div class="span__sides">
        <div class="span__side" data-rise>
            <p class="span__lead" data-soft>You do not need to know everything to help. Your experience can be someone else’s starting point.</p>
            <ul>
                <li data-soft style="--s:1"><b>Share what you know</b>Create a skill listing and set your availability.</li>
                <li data-soft style="--s:2"><b>Connect with a learner</b>Review requests and agree on a useful session.</li>
                <li data-soft style="--s:3"><b>Keep building</b>Track progress and exchange feedback after learning.</li>
            </ul>
            <a class="btn btn--toner" href="{{ $offer }}">Offer your skill <x-icon name="arrow-right"/></a>
        </div>
        <div class="span__side" data-rise>
            <p class="span__lead" data-soft>There is more than one way to grow. SkillBridge makes it easier to find people, make a plan and keep learning.</p>
            <ul>
                <li data-soft style="--s:1"><b>Discover people</b>Browse by topic, level, learning format and location.</li>
                <li data-soft style="--s:2"><b><a href="{{ auth()->check() ? route('advanced.recommendations') : route('register') }}">Find your next step</a></b>Get suggestions shaped by what you save and request.</li>
                <li data-soft style="--s:3"><b><a href="{{ auth()->check() ? route('advanced.progress') : route('register') }}">Make progress visible</a></b>Track goals, book sessions and collect feedback.</li>
            </ul>
            <a class="btn btn--toner" href="{{ route('skills.index') }}">Explore skills <x-icon name="arrow-right"/></a>
        </div>
    </div>
</section>
@endsection

@section('closing')
<div class="closing">
    <h2 data-rise data-words>Know something useful? Someone wants to learn it.</h2>
    <a class="btn btn--pen btn--lg" href="{{ $offer }}">{{ auth()->check() ? 'Offer a skill' : 'Create your free profile' }} <x-icon name="arrow-right"/></a>
</div>
@endsection
