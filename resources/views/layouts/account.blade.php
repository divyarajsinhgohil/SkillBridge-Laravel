{{-- Signed-in pages: compact heading, index tabs and a quiet footer. --}}
@extends('layouts.app')
@section('body-class','site--account')
@section('subnav')
@php
    $tabs = [
        ['dashboard','Overview','home','dashboard'],
        ['my-space','Requests','inbox','my-space'],
        ['messages.index','Messages','chat','messages.*'],
        ['advanced.availability','Bookings','calendar','advanced.availability'],
        ['advanced.favorites','Saved','bookmark','advanced.favorites'],
        ['advanced.recommendations','For you','compass','advanced.recommendations'],
        ['advanced.progress','Progress','trend','advanced.progress'],
        ['advanced.certificates','Certificates','medal','advanced.certificates'],
        ['advanced.assistant','Assistant','search','advanced.assistant*'],
        ['profile.edit','Profile','user','profile.*'],
    ];
@endphp
<nav class="index-tabs" aria-label="My space"><div class="wrap" data-index-tabs>
    @foreach($tabs as [$route,$label,$icon,$match])
        <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($match)]) @if(request()->routeIs($match)) aria-current="page" @endif><x-icon :name="$icon" size="18"/>{{ $label }}</a>
    @endforeach
</div></nav>
@endsection
@section('content')
<div class="desk @yield('desk-class')"><div class="wrap">
    @hasSection('heading')
    <div class="desk__head">
        <div><h1>@yield('heading')</h1>@hasSection('intro')<p>@yield('intro')</p>@endif</div>
        @yield('head-action')
    </div>
    @endif
    @yield('desk')
</div></div>
@endsection
@section('footer')
@include('partials.footer-quiet')
@endsection
