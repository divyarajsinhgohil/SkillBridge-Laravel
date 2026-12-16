@extends('layouts.app')
@section('title',$skill->title)
@section('content')
<section class="detail-wrap"><div class="container"><a class="back-link" href="{{ route('skills.index') }}">← Back to explore</a><div class="detail-grid"><div><div class="detail-image" style="background-image:url('{{ $skill->image ?: 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80' }}')"><span class="pill">{{ $skill->category->icon }} {{ $skill->category->name }}</span></div><div class="detail-content"><div class="eyebrow">{{ $skill->level }} · {{ $skill->mode }}</div><h1>{{ $skill->title }}</h1><p class="lead">{{ $skill->short_description }}</p><div class="prose">{!! nl2br(e($skill->description)) !!}</div></div></div><aside class="request-card"><div class="skill-owner large"><span class="avatar avatar-lg">{{ $skill->user->initials() }}</span><div><strong>{{ $skill->user->name }}</strong><small>{{ $skill->user->location ?: 'Remote' }}</small></div></div><div class="owner-note">“I like keeping sessions practical, friendly and focused on something you can actually use.”</div>@auth @if(auth()->id() !== $skill->user_id)<h3>Interested in learning?</h3><form action="{{ route('requests.store',$skill) }}" method="POST">@csrf<label>Your message</label><textarea name="message" rows="5" required placeholder="Tell {{ \Illuminate\Support\Str::before($skill->user->name,' ') }} what you'd like to learn..."></textarea>@error('message')<small class="error-text">{{ $message }}</small>@enderror<button class="btn btn-primary full" type="submit">Send learning request →</button></form>@else<div class="own-skill"><span>✓</span><div><strong>This is your skill</strong><p>Manage it from your dashboard.</p></div></div>@endif @else<div><h3>Ready to learn?</h3><p>Create a free account to send a request to {{ \Illuminate\Support\Str::before($skill->user->name,' ') }}.</p><a class="btn btn-primary full" href="{{ route('login',['redirect'=>url()->current()]) }}">Log in to request</a><a class="btn btn-ghost full" href="{{ route('register') }}">Join SkillBridge</a></div>@endauth@auth
@if(auth()->id() !== $skill->user_id)
<div style="border-top:1px solid #eee;margin-top:22px;padding-top:18px"><h3>Save to learning progress</h3><form method="POST" action="{{ route('advanced.progress.save',$skill) }}" style="display:grid;gap:10px">@csrf @method('PUT')<label>Progress (%)<input type="number" name="progress_percent" min="0" max="100" value="0" required></label><label>Target date<input type="date" name="target_date" min="{{ now()->toDateString() }}"></label><label>Notes<textarea name="notes" rows="2" maxlength="2000" placeholder="What do you want to practise?"></textarea></label><button class="btn btn-ghost full" type="submit">Track this skill</button></form></div>
@endif
@endauth
@if(isset($availableSlots) && $availableSlots->count())
<div style="border-top:1px solid #eee;margin-top:22px;padding-top:18px"><h3>Available sessions</h3>
@foreach($availableSlots as $slot)
<div style="border:1px solid #eee;border-radius:12px;padding:12px;margin:10px 0"><strong>{{ $slot->starts_at->format('D, d M · h:i A') }}</strong><p>{{ $slot->mode }} {{ $slot->location ? '· '.$slot->location : '' }}</p>
@auth
@if(auth()->id() !== $skill->user_id)
<form method="POST" action="{{ route('advanced.bookings.store',$slot) }}" style="display:grid;gap:8px">@csrf<input type="hidden" name="skill_id" value="{{ $skill->id }}"><input name="topic" maxlength="160" required placeholder="What would you like to cover?"><textarea name="notes" rows="2" maxlength="1500" placeholder="Optional notes"></textarea><button class="btn btn-primary btn-sm">Request session</button></form>
@endif
@else<a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Log in to book</a>@endauth
</div>
@endforeach
</div>
@endif
<form method="POST" action="{{ route('advanced.reports.store',$skill) }}" style="border-top:1px solid #eee;margin-top:22px;padding-top:16px">@csrf<details><summary>Report this skill</summary><label>Reason<select name="reason" required><option value="">Choose a reason</option>@foreach(['Misleading information','Inappropriate content','Spam or scam','Copyright concern','Other'] as $reason)<option>{{ $reason }}</option>@endforeach</select></label><textarea name="details" rows="2" maxlength="1500" placeholder="Additional details (optional)"></textarea><button class="btn btn-ghost btn-sm" type="submit">Submit report</button></details></form>
</aside></div></div></section>
@if($skill->reviews->count())
<section class="section"><div class="container"><h2>Community reviews @if($skill->reviews_avg_rating)· ★ {{ number_format($skill->reviews_avg_rating,1) }}/5 @endif</h2><div class="skills-grid">
@foreach($skill->reviews as $review)<article class="panel" style="padding:18px"><strong>{{ str_repeat('★',$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</strong><h3>{{ $review->title ?: 'Learning experience' }}</h3><p>{{ $review->comment }}</p><small>By {{ $review->reviewer->name }}</small></article>@endforeach
</div></div></section>
@endif
@if($related->count())<section class="section section-soft"><div class="container"><div class="section-head"><div><span class="eyebrow">MORE LIKE THIS</span><h2>Keep exploring</h2></div></div><div class="skills-grid">@foreach($related as $skill) @include('partials.skill-card',['skill'=>$skill]) @endforeach</div></div></section>@endif
@endsection
