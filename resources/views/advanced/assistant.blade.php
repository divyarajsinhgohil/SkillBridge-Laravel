@extends('layouts.account')
@section('title','Learning assistant')
@section('heading','Learning assistant')
@section('intro','Describe your goal and get skill matches from the SkillBridge catalogue. It searches locally and does not send your data to an external AI service.')
@section('desk')
@include('partials.validation')
<form method="POST" action="{{ route('advanced.assistant.run') }}" class="wish paper-mint">@csrf
    <label class="wish__goal"><span>I want to</span><input name="goal" maxlength="240" required value="{{ old('goal',$goal ?? '') }}" placeholder="build a website, improve spoken English"></label>
    <label><span>as a</span><select name="level" required>@foreach(['Beginner','Intermediate','Advanced'] as $level)<option value="{{ $level }}" @selected(old('level',$selectedLevel ?? 'Beginner')===$level)>{{ $level }}</option>@endforeach</select></label>
    <label><span>and meet</span><select name="mode" required>@foreach(['Online'=>'Online','In person'=>'In person','Both'=>'Either way'] as $mode=>$label)<option value="{{ $mode }}" @selected(old('mode',$selectedMode ?? 'Online')===$mode)>{{ $label }}</option>@endforeach</select></label>
    <button class="btn btn--pen">Suggest skills <x-icon name="arrow-right"/></button>
</form>
@if(isset($skills))
    <h2 class="twin__title">Suggestions for “{{ $goal }}”</h2>
    @if($skills->count())<div class="flyers">@foreach($skills as $skill)@include('partials.skill-card',['skill'=>$skill])@endforeach</div>
    @else<x-empty title="No matching skills yet">Nothing matching is currently listed. Try a broader goal or a different level.</x-empty>@endif
@endif
@endsection
