@extends('layouts.app')
@section('title','Log in')
@section('body-class','site--auth')
@section('content')
<section class="gate">
    <div class="gate__art paper-sky"><img src="{{ asset('images/taking-notes.jpg') }}" alt=""><div><h2>Good skills deserve a good community.</h2><p>Find someone to learn from, or become the person someone learns from.</p></div></div>
    <div class="gate__panel"><div class="gate__box">
        <h1>Welcome back</h1><p class="lead">Pick up where you left off.</p>
        @include('partials.validation')
        <form class="stack" method="POST" action="{{ route('login.store') }}">@csrf
            <label class="field">Email address<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com"></label>
            <label class="field">Password<input type="password" name="password" required autocomplete="current-password"></label>
            <label class="check"><input type="checkbox" name="remember"><span>Remember me</span></label>
            <button class="btn btn--pen btn--full" type="submit">Log in <x-icon name="arrow-right"/></button>
        </form>
        <p class="gate__switch">New here? <a href="{{ route('register') }}">Create a free account</a></p>
        <dl class="demo-keys"><dt>Demo admin</dt><dd>admin@skillbridge.test / password</dd><dt>Demo member</dt><dd>aarav@skillbridge.test / password</dd></dl>
    </div></div>
</section>
@endsection
@section('footer')@include('partials.footer-quiet')@endsection
