{{--
    A skill listing, printed as a flyer.
    $skill    required
    $wide     landscape layout (photo beside the text)
    $compact  title, photo and tabs only
    Torn-off tabs = real learning requests for this skill.
--}}
@php
    $wide = $wide ?? false;
    $compact = $compact ?? false;
    $tabs = $wide ? 13 : 7;
    $asked = (int) ($skill->requests_count ?? 0);
    $torn = collect(range(0, $tabs - 1))->map(fn ($i) => ($skill->id * 2 + $i * 5) % $tabs)->take(min($asked, $tabs - 2));
    $length = mb_strlen($skill->title);
    $longest = collect(preg_split('/[\s\/-]+/', $skill->title))->max(fn ($w) => mb_strlen($w));
    $scale = $length <= 20 && $longest <= 8 ? 'xl' : ($length <= 31 && $longest <= 10 ? 'lg' : 'md');
    $teacher = \Illuminate\Support\Str::before($skill->user->name, ' ');
    $canSave = auth()->check() && auth()->id() !== $skill->user_id;
@endphp
<article @class(['flyer', 'paper-'.$skill->category->paper(), 'flyer--wide' => $wide, 'flyer--compact' => $compact, 'flyer--plain' => ! $skill->image])>
    <div class="flyer__sheet">
        <div class="flyer__top"><span>{{ $skill->category->name }}</span>@unless($canSave && ! $compact)<span>{{ $skill->level }}</span>@endunless</div>
        <h3 class="flyer__title flyer__title--{{ $scale }}"><a href="{{ route('skills.show',$skill) }}">{{ $skill->title }}</a></h3>
        @if($skill->image)
        <div class="flyer__photo"><img src="{{ $skill->image }}" alt="" loading="lazy" onerror="this.closest('.flyer').classList.add('flyer--plain');this.parentNode.remove()"></div>
        @endif
        @unless($compact)
        <div class="flyer__copy">
            <p class="flyer__text">{{ $skill->short_description }}</p>
            <p class="flyer__facts">{{ $skill->level }} · {{ $skill->format() }}@if($asked) · {{ $asked }} {{ \Illuminate\Support\Str::plural('person', $asked) }} asked @endif</p>
            <div class="flyer__by">
                <x-avatar :user="$skill->user"/>
                <div><strong>{{ $skill->user->name }}</strong><small>{{ $skill->user->location ?: 'Remote' }}</small></div>
                @if($skill->reviews_avg_rating)<span class="rating"><x-icon name="star" size="16"/>{{ number_format($skill->reviews_avg_rating,1) }}</span>@endif
            </div>
        </div>
        @if($canSave)
        @php $saved = auth()->user()->hasSaved($skill); @endphp
        <form class="flyer__save" method="POST" action="{{ route('advanced.favorites.toggle',$skill) }}">@csrf
            <button type="submit" aria-pressed="{{ $saved ? 'true' : 'false' }}" aria-label="{{ $saved ? 'Remove from saved' : 'Save' }}: {{ $skill->title }}" title="{{ $saved ? 'Saved. Click to remove' : 'Save for later' }}"><x-icon :name="$saved ? 'bookmark-filled' : 'bookmark'" size="22"/></button>
        </form>
        @endif
        @endunless
    </div>
    <div class="flyer__tabs" aria-hidden="true" data-tear="{{ route('skills.show',$skill) }}">
        @for($i = 0; $i < $tabs; $i++)
            @if($torn->contains($i))<span class="tab tab--torn"></span>@else<span class="tab"><b>{{ $teacher }}</b><i>{{ $skill->mode === 'Both' ? 'Either way' : $skill->mode }}</i></span>@endif
        @endfor
    </div>
</article>
