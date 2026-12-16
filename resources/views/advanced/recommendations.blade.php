@extends('layouts.account')
@section('title','Recommended for you')
@section('heading','Picked for you')
@section('intro','Suggestions are based on your saved skills and learning-request categories.')
@section('desk')
@if($skills->count())<div class="flyers">@foreach($skills as $skill)@include('partials.skill-card',['skill'=>$skill])@endforeach</div>{{ $skills->links() }}
@else<x-empty title="Nothing to recommend yet" :href="route('skills.index')" action="Explore skills">Explore and save skills to help us tailor your suggestions.</x-empty>@endif
@endsection
