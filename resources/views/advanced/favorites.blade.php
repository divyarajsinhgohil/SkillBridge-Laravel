@extends('layouts.account')
@section('title','Saved skills')
@section('heading','Saved skills')
@section('intro','Keep interesting learning opportunities in one place.')
@section('desk')
@if($skills->count())<div class="flyers">@foreach($skills as $skill)@include('partials.skill-card',['skill'=>$skill])@endforeach</div>{{ $skills->links() }}
@else<x-empty title="No saved skills yet" :href="route('skills.index')" action="Explore skills">Use the bookmark on any flyer to keep it here.</x-empty>@endif
@endsection
