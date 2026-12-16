@extends('layouts.app')
@section('title',$skill->title)
@section('content')
@php
    $teacher = \Illuminate\Support\Str::before($skill->user->name,' ');
    $mine = auth()->id() === $skill->user_id;
    $asked = $skill->requests_count ?? 0;
@endphp
<article class="poster paper-{{ $skill->category->paper() }}">
    <div class="poster__band"><div class="wrap">
        <a class="link link--back" href="{{ route('skills.index') }}"><x-icon name="arrow-left"/> Back to the board</a>
        <h1>{{ $skill->title }}</h1>
        <p class="poster__lead">{{ $skill->short_description }}</p>
        <dl class="poster__facts">
            <div><dt>Subject</dt><dd><a href="{{ route('skills.index',['category'=>$skill->category_id]) }}">{{ $skill->category->icon }} {{ $skill->category->name }}</a></dd></div>
            <div><dt>Level</dt><dd>{{ $skill->level }}</dd></div>
            <div><dt>Format</dt><dd>{{ $skill->format() }}</dd></div>
            @if($skill->reviews_avg_rating)<div><dt>Rating</dt><dd>{{ number_format($skill->reviews_avg_rating,1) }} from {{ $skill->reviews->count() }} {{ \Illuminate\Support\Str::plural('review',$skill->reviews->count()) }}</dd></div>@endif
        </dl>
    </div></div>
    <div class="wrap poster__grid">
        <div class="poster__main">
            @if($skill->image)<div class="poster__photo"><img src="{{ $skill->image }}" alt="" onerror="this.parentNode.remove()"></div>@endif
            <section><h2>What you'll get</h2><div class="prose">{!! nl2br(e($skill->description)) !!}</div></section>
            <section class="teacher">
                <x-avatar :user="$skill->user" size="lg"/>
                <div><h2>{{ $skill->user->name }}</h2><p class="teacher__place"><x-icon name="place" size="16"/>{{ $skill->user->location ?: 'Remote' }}</p>@if($skill->user->bio)<p>{{ $skill->user->bio }}</p>@endif</div>
            </section>
            @if($availableSlots->count())
            <section><h2>Open sessions</h2>
                <div class="slots">
                @foreach($availableSlots as $slot)
                    <details class="slot">
                        <summary>
                            <span class="slot__day"><b>{{ $slot->starts_at->format('j') }}</b>{{ $slot->starts_at->format('M') }}</span>
                            <span><strong>{{ $slot->starts_at->format('l, g:i A') }}</strong><small>{{ $slot->mode }}{{ $slot->location ? ', '.$slot->location : '' }}</small></span>
                            <em>{{ $mine ? 'Yours' : 'Book' }}</em>
                        </summary>
                        @auth
                            @unless($mine)
                            <form class="stack" method="POST" action="{{ route('advanced.bookings.store',$slot) }}">@csrf<input type="hidden" name="skill_id" value="{{ $skill->id }}">
                                <label class="field">What would you like to cover?<input name="topic" maxlength="160" required></label>
                                <label class="field">Notes (optional)<textarea name="notes" rows="2" maxlength="1500"></textarea></label>
                                <button class="btn btn--pen btn--sm">Request this session</button>
                            </form>
                            @else<p class="slot__own">This is one of your own sessions. <a class="link" href="{{ route('advanced.availability') }}">Manage bookings</a></p>@endunless
                        @else
                            <p class="slot__own"><a class="link" href="{{ route('login') }}">Log in to book</a></p>
                        @endauth
                    </details>
                @endforeach
                </div>
            </section>
            @endif
            @if($skill->reviews->count())
            <section><h2>What learners said</h2>
                <div class="reviews">
                @foreach($skill->reviews as $review)
                    <blockquote><span class="stars" role="img" aria-label="{{ $review->rating }} out of 5">@for($i=1;$i<=5;$i++)<x-icon name="star" size="18" @class(['is-off'=>$i>$review->rating])/>@endfor</span><h3>{{ $review->title ?: 'Learning experience' }}</h3><p>{{ $review->comment }}</p><footer>{{ $review->reviewer->name }}</footer></blockquote>
                @endforeach
                </div>
            </section>
            @endif
        </div>
        <aside class="poster__side">
            <div class="ask" id="request">
                <div class="ask__sheet">
                @auth
                    @if($mine)
                        <h2>This is your skill</h2><p>Manage it, and the people asking about it, from your own space.</p>
                        <a class="btn btn--pen btn--full" href="{{ route('dashboard') }}">Go to my space</a>
                    @else
                        <h2>Take a tab</h2>
                        <p>{{ $asked ? $asked.' '.\Illuminate\Support\Str::plural('person',$asked).' already asked.' : 'Nobody has asked yet. Be the first.' }}</p>
                        <form class="stack" action="{{ route('requests.store',$skill) }}" method="POST">@csrf
                            <label class="field">Your message to {{ $teacher }}<textarea name="message" rows="5" maxlength="1000" required placeholder="What would you like to learn, and what are you hoping to build?">{{ old('message') }}</textarea></label>
                            @error('message')<small class="error-text">{{ $message }}</small>@enderror
                            <button class="btn btn--pen btn--full" type="submit">Send learning request <x-icon name="arrow-right"/></button>
                        </form>
                    @endif
                @else
                    <h2>Ready to learn?</h2><p>Create a free account to send a request to {{ $teacher }}.</p>
                    <div class="stack"><a class="btn btn--pen btn--full" href="{{ route('login',['redirect'=>url()->current()]) }}">Log in to request</a><a class="btn btn--line btn--full" href="{{ route('register') }}">Join SkillBridge</a></div>
                @endauth
                </div>
                <div class="ask__tabs" aria-hidden="true">@for($i=0;$i<8;$i++)<span class="tab {{ $i < min($asked,6) ? 'tab--torn' : '' }}">@if($i >= min($asked,6))<b>{{ $teacher }}</b>@endif</span>@endfor</div>
            </div>
            @auth
            @unless($mine)
            <details class="side-box"><summary>Track your progress</summary>
                <form class="stack" method="POST" action="{{ route('advanced.progress.save',$skill) }}">@csrf @method('PUT')
                    <label class="field">How far along are you? <output data-range-out>0%</output><input type="range" name="progress_percent" min="0" max="100" step="5" value="0" data-range></label>
                    <label class="field">Target date<input type="date" name="target_date" min="{{ now()->toDateString() }}"></label>
                    <label class="field">Notes<textarea name="notes" rows="2" maxlength="2000" placeholder="What do you want to practise?"></textarea></label>
                    <button class="btn btn--line btn--full" type="submit">Track this skill</button>
                </form>
            </details>
            <details class="side-box"><summary>Report this skill</summary>
                <form class="stack" method="POST" action="{{ route('advanced.reports.store',$skill) }}">@csrf
                    <label class="field">Reason<select name="reason" required><option value="">Choose a reason</option>@foreach(['Misleading information','Inappropriate content','Spam or scam','Copyright concern','Other'] as $reason)<option>{{ $reason }}</option>@endforeach</select></label>
                    <label class="field">Details (optional)<textarea name="details" rows="2" maxlength="1500"></textarea></label>
                    <button class="btn btn--line btn--full" type="submit">Submit report</button>
                </form>
            </details>
            @endunless
            @endauth
        </aside>
    </div>
</article>
@if($related->count())
<section class="board"><div class="wrap"><div class="head"><h2>More in {{ $skill->category->name }}</h2></div><div class="flyers">@foreach($related as $item) @include('partials.skill-card',['skill'=>$item]) @endforeach</div></div></section>
@endif
@endsection
