<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','SkillBridge') · Skill exchange, made human</title>
    <meta name="description" content="SkillBridge helps people teach what they know and learn what they need.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="site-body">
<header class="site-header"><div class="container nav-wrap">
    <a class="brand" href="{{ route('home') }}"><span class="brand-mark">S</span><span>Skill<span>Bridge</span></span></a>
    <button class="nav-toggle" data-nav-toggle aria-label="Toggle navigation">☰</button>
    <nav class="main-nav" data-nav>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home')?'active':'' }}">Home</a>
        <a href="{{ route('skills.index') }}" class="{{ request()->routeIs('skills.*')?'active':'' }}">Explore skills</a>
        <a href="{{ route('home') }}#why-skillbridge">Why SkillBridge</a>
        <a href="{{ route('home') }}#how-it-works">How it works</a>
        @auth
            <a href="{{ route('dashboard') }}">My space</a>
            <a href="{{ route('advanced.recommendations') }}">For you</a>
            <a href="{{ route('advanced.favorites') }}">Saved</a>
            <a href="{{ route('advanced.availability') }}">Bookings</a>
            <a href="{{ route('messages.index') }}" class="messages-nav-link">
                Messages
                @php($unreadMessages = auth()->user()->unreadMessagesCount())
                @if($unreadMessages > 0)
                    <span class="message-count">{{ $unreadMessages > 99 ? '99+' : $unreadMessages }}</span>
                @endif
            </a>
            @if(auth()->user()->isAdmin()) <a href="{{ route('admin.dashboard') }}" class="admin-link">Admin</a> @endif
            <div class="nav-user"><span class="avatar avatar-sm">{{ auth()->user()->initials() }}</span><span>{{ \Illuminate\Support\Str::before(auth()->user()->name,' ') }}</span></div>
            <form action="{{ route('logout') }}" method="POST" class="inline-form">@csrf<button class="nav-logout">Log out</button></form>
        @else
            <a href="{{ route('login') }}">Log in</a><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Join free</a>
        @endauth
    </nav>
</div></header>
@if(session('success') || session('error'))
<div class="flash-wrap container"><div class="flash {{ session('error')?'flash-error':'flash-success' }}">{{ session('success') ?? session('error') }}</div></div>
@endif
<main>@yield('content')</main>
<footer class="site-footer"><div class="container footer-grid"><div><a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark">S</span><span>Skill<span>Bridge</span></span></a><p>Trade knowledge. Meet good people.<br>Build skills that actually matter.</p></div><div><h4>Explore</h4><a href="{{ route('skills.index') }}">All skills</a><a href="{{ route('register') }}">Offer a skill</a><a href="{{ route('login') }}">My account</a></div><div><h4>Company</h4><a href="{{ route('home') }}#how-it-works">How it works</a><a href="{{ route('contact') }}">Contact</a></div></div><div class="container footer-bottom"><span>© {{ date('Y') }} SkillBridge</span><span>Made for curious people.</span></div></footer>
</body></html>
