<article class="skill-card">
    <a class="skill-image" href="{{ route('skills.show',$skill) }}" style="background-image:url('{{ $skill->image ?: 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80' }}')"><span class="pill">{{ $skill->category->icon }} {{ $skill->category->name }}</span></a>
    <div class="skill-body">
        @auth
        @if(auth()->id() !== $skill->user_id)
        <form method="POST" action="{{ route('advanced.favorites.toggle',$skill) }}" style="display:flex;justify-content:flex-end;margin-bottom:6px">@csrf<button type="submit" class="btn btn-ghost btn-sm" aria-label="Save or remove saved skill">♡ Save</button></form>
        @endif
        @endauth<div class="skill-owner"><span class="avatar">{{ $skill->user->initials() }}</span><div><strong>{{ $skill->user->name }}</strong><small>{{ $skill->user->location ?: 'Remote' }}</small></div></div><h3><a href="{{ route('skills.show',$skill) }}">{{ $skill->title }}</a></h3><p>{{ $skill->short_description }}</p><div class="skill-meta"><span>{{ $skill->level }}</span><span>·</span><span>{{ $skill->mode }}</span>@if(isset($skill->reviews_avg_rating) && $skill->reviews_avg_rating)<span>★ {{ number_format($skill->reviews_avg_rating,1) }}</span>@endif</div></div>
</article>
