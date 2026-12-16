<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#2334d9">
    <title>@yield('title','SkillBridge') · SkillBridge</title>
    <meta name="description" content="SkillBridge helps people teach what they know and learn what they need.">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @include('partials.fonts')
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
@php
    $me = auth()->user();
    $unreadMessages = $me ? $me->unreadMessagesCount() : 0;
    $unreadNotices = $me ? $me->unreadNotifications()->count() : 0;
@endphp
<body class="site @yield('body-class')">
<a class="skip" href="#main">Skip to content</a>
<header class="top">
    <div class="wrap top__in">
        <x-brand/>
        <nav class="top__nav" id="site-nav" data-nav aria-label="Main">
            <a href="{{ route('skills.index') }}" @class(['is-active' => request()->routeIs('skills.index','skills.show')])>Explore skills</a>
            <a href="{{ route('home') }}#why-skillbridge">Why SkillBridge</a>
            <a href="{{ route('home') }}#how-it-works">How it works</a>
            <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')])>Contact</a>
            @guest
                <a class="top__login" href="{{ route('login') }}">Log in</a>
            @endguest
        </nav>
        <div class="top__tools">
            @auth
                <a class="tool" href="{{ route('messages.index') }}" aria-label="Messages{{ $unreadMessages ? ', '.$unreadMessages.' unread' : '' }}">
                    <x-icon name="chat" size="22"/>
                    @if($unreadMessages)<span class="tool__count">{{ $unreadMessages > 99 ? '99+' : $unreadMessages }}</span>@endif
                </a>
                <a class="tool" href="{{ route('notifications.index') }}" aria-label="Notifications{{ $unreadNotices ? ', '.$unreadNotices.' unread' : '' }}">
                    <x-icon name="bell" size="22"/>
                    @if($unreadNotices)<span class="tool__count">{{ $unreadNotices > 99 ? '99+' : $unreadNotices }}</span>@endif
                </a>
                <details class="me" data-menu>
                    <summary><x-avatar :user="$me" size="sm"/><span class="me__name">{{ \Illuminate\Support\Str::before($me->name,' ') }}</span></summary>
                    <div class="me__menu">
                        <a href="{{ route('dashboard') }}">My space</a>
                        <a href="{{ route('my-space') }}">Requests</a>
                        <a href="{{ route('advanced.favorites') }}">Saved skills</a>
                        <a href="{{ route('advanced.availability') }}">Bookings</a>
                        <a href="{{ route('profile.edit') }}">Edit profile</a>
                        @if($me->isAdmin())<a class="me__admin" href="{{ route('admin.dashboard') }}">Admin console</a>@endif
                        <form action="{{ route('logout') }}" method="POST">@csrf<button>Log out</button></form>
                    </div>
                </details>
            @else
                <a class="btn btn--pen btn--sm" href="{{ route('register') }}">Join free</a>
            @endauth
            <button class="top__toggle" type="button" data-nav-toggle aria-controls="site-nav" aria-expanded="false" aria-label="Menu">
                <x-icon name="menu" size="26" class="when-closed"/><x-icon name="close" size="26" class="when-open"/>
            </button>
        </div>
    </div>
</header>
@yield('subnav')
@if(session('success') || session('error'))
<div class="flash flash--{{ session('error') ? 'error' : 'success' }}" role="status" data-flash>
    <div class="wrap"><span>{{ session('success') ?? session('error') }}</span><button type="button" data-flash-close aria-label="Dismiss"><x-icon name="close"/></button></div>
</div>
@endif
<main id="main">@yield('content')</main>
@hasSection('footer')
    @yield('footer')
@else
    @include('partials.footer')
@endif
</body>
</html>
