@extends('layouts.account')
@section('title','Offer a skill')
@section('heading','Write your flyer')
@section('intro','Give people enough detail to understand what they can learn from you. An admin checks new listings before they go on the board.')
@section('desk')
<div class="writer" data-writer>
    <form class="panel stack" method="POST" action="{{ route('skills.store') }}">@csrf
        @include('partials.validation')
        <label class="field">Skill title<input name="title" value="{{ old('title') }}" maxlength="150" placeholder="Build your first Laravel app" required data-write="title"></label>
        <label class="field">Short description<input name="short_description" value="{{ old('short_description') }}" maxlength="240" placeholder="One clear sentence that makes the skill interesting." required data-write="text"></label>
        <div class="pair">
            <label class="field">Category<select name="category_id" required data-write="category"><option value="">Choose a category</option>@foreach($categories as $category)<option value="{{ $category->id }}" data-paper="{{ $category->paper() }}" data-name="{{ $category->name }}" @selected(old('category_id')==$category->id)>{{ $category->icon }} {{ $category->name }}</option>@endforeach</select></label>
            <label class="field">Level<select name="level" required data-write="level">@foreach(['Beginner','Intermediate','Advanced'] as $level)<option @selected(old('level')===$level)>{{ $level }}</option>@endforeach</select></label>
            <label class="field">Format<select name="mode" required>@foreach(['Online'=>'Online','In person'=>'In person','Both'=>'Online or in person'] as $mode=>$label)<option value="{{ $mode }}" @selected(old('mode')===$mode)>{{ $label }}</option>@endforeach</select></label>
            <label class="field">Location (optional)<input name="location" value="{{ old('location',auth()->user()->location) }}" placeholder="e.g. Rajkot"></label>
        </div>
        <label class="field">What will learners get?<textarea name="description" rows="8" maxlength="3000" placeholder="Explain your approach, what you'll cover and who this is for." required>{{ old('description') }}</textarea></label>
        <label class="field">Cover image URL (optional)<input type="url" name="image" value="{{ old('image') }}" placeholder="https://" data-write="image"></label>
        <div class="actions"><a class="btn btn--line" href="{{ route('dashboard') }}">Cancel</a><button class="btn btn--pen" type="submit">Submit for approval <x-icon name="arrow-right"/></button></div>
    </form>
    <div class="writer__preview" aria-hidden="true">
        <article class="flyer flyer--plain paper-canary" data-preview>
            <div class="flyer__sheet">
                <div class="flyer__top"><span data-show="category">Category</span><span data-show="level">Beginner</span></div>
                <h3 class="flyer__title flyer__title--lg" data-show="title">Your skill title</h3>
                <div class="flyer__photo" hidden><img alt="" data-show="image"></div>
                <div class="flyer__copy"><p class="flyer__text" data-show="text">One clear sentence that makes the skill interesting.</p>
                <div class="flyer__by"><x-avatar :user="auth()->user()"/><div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->location ?: 'Remote' }}</small></div></div></div>
            </div>
            <div class="flyer__tabs">@for($i=0;$i<7;$i++)<span class="tab"><b>{{ \Illuminate\Support\Str::before(auth()->user()->name,' ') }}</b></span>@endfor</div>
        </article>
        <p>Your flyer, as it will look on the board.</p>
    </div>
</div>
@endsection
