@extends('layouts.app')
@php
    $code = $exception->getStatusCode();
    $heading = [403 => 'This one is not yours to open.', 404 => 'This flyer has been taken down.', 419 => 'This page sat open too long.', 429 => 'Slow down a little.'][$code] ?? 'That did not go through.';
    $hint = [403 => 'You may need to log in with a different account.', 404 => 'It may have been removed, or the link has a typo in it.', 419 => 'Go back, refresh the page and try again.', 429 => 'Too many tries in a short time. Wait a minute and try again.'][$code] ?? ($exception->getMessage() ?: 'Go back and try again.');
@endphp
@section('title', $heading)
@section('content')
<section class="lost paper-canary">
    <div class="wrap">
        <p class="lost__code">Error {{ $code }}</p>
        <h1>{{ $heading }}</h1>
        <p class="lead">{{ $hint }}</p>
        <a class="btn btn--pen" href="{{ route('skills.index') }}">Back to the board <x-icon name="arrow-right"/></a>
    </div>
</section>
@endsection
