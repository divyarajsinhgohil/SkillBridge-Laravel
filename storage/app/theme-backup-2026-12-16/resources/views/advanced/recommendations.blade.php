@extends('layouts.app')
@section('title','Recommended for you')
@section('content')
<section class="section"><div class="container"><span class="eyebrow">PERSONALISED DISCOVERY</span><h1>Recommended for you</h1><p>Suggestions are based on your saved skills and learning-request categories.</p>
@if($skills->count())<div class="skills-grid">@foreach($skills as $skill)@include('partials.skill-card',['skill'=>$skill])@endforeach</div>{{ $skills->links() }}@else<div class="empty-state"><h3>Nothing to recommend yet</h3><p>Explore and save skills to help us tailor your suggestions.</p><a class="btn btn-primary" href="{{ route('skills.index') }}">Explore skills</a></div>@endif</div></section>
@endsection
