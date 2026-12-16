@extends('layouts.app')
@section('title','Saved skills')
@section('content')
<section class="section"><div class="container"><span class="eyebrow">YOUR SHORTLIST</span><h1>Saved skills</h1><p>Keep interesting learning opportunities in one place.</p>
@if($skills->count())<div class="skills-grid">@foreach($skills as $skill)@include('partials.skill-card',['skill'=>$skill])@endforeach</div>{{ $skills->links() }}@else<div class="empty-state"><h3>No saved skills yet</h3><p>Use the save button on a skill to add it here.</p><a class="btn btn-primary" href="{{ route('skills.index') }}">Explore skills</a></div>@endif</div></section>
@endsection
