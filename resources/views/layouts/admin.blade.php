<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Admin') · SkillBridge admin</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @include('partials.fonts')
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
@php
    $links = [
        ['admin.dashboard','Overview','home','admin.dashboard'],
        ['admin.users.index','Users','users','admin.users.*'],
        ['admin.categories.index','Categories','tag','admin.categories.*'],
        ['admin.skills.index','Skills','sheet','admin.skills.*'],
        ['admin.analytics','Analytics and exports','chart','admin.analytics'],
        ['admin.reports','Reports','flag','admin.reports*'],
    ];
@endphp
<body class="admin">
<a class="skip" href="#main">Skip to content</a>
<aside class="side">
    <x-brand :href="route('admin.dashboard')"/>
    <p class="side__label">Admin console</p>
    <button class="top__toggle" type="button" data-nav-toggle aria-controls="admin-nav" aria-expanded="false" aria-label="Menu"><x-icon name="menu" size="26" class="when-closed"/><x-icon name="close" size="26" class="when-open"/></button>
    <nav class="side__nav" id="admin-nav" data-nav aria-label="Admin">
        @foreach($links as [$route,$label,$icon,$match])
        <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($match)]) @if(request()->routeIs($match)) aria-current="page" @endif><x-icon :name="$icon"/>{{ $label }}</a>
        @endforeach
        <div class="side__end">
            <a href="{{ route('home') }}"><x-icon name="arrow-up-right"/>View website</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button><x-icon name="logout"/>Log out</button></form>
        </div>
    </nav>
</aside>
<main class="console" id="main">
    <header class="console__top">
        <div><p>{{ date('l, j F Y') }}</p><h1>@yield('page-heading','Overview')</h1></div>
        <div class="console__me"><x-avatar :user="auth()->user()"/><div>{{ auth()->user()->name }}<small>Administrator</small></div></div>
    </header>
    @if(session('success') || session('error'))
    <div class="flash flash--{{ session('error') ? 'error' : 'success' }}" role="status" data-flash><div class="wrap"><span>{{ session('success') ?? session('error') }}</span><button type="button" data-flash-close aria-label="Dismiss"><x-icon name="close"/></button></div></div>
    @endif
    @yield('content')
</main>
</body>
</html>
