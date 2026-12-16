@extends('layouts.app')
@section('title','Create account')
@section('body-class','site--auth')
@section('content')
<section class="gate">
    <div class="gate__art paper-mint"><img src="{{ asset('images/study-table.jpg') }}" alt=""><div><h2>Teach what you know. Learn what you don’t.</h2><p>A place for practical knowledge, generous people and small wins.</p></div></div>
    <div class="gate__panel"><div class="gate__box">
        <h1>Join SkillBridge</h1><p class="lead">Free forever. No course subscriptions.</p>
        @include('partials.validation')
        <form class="stack" method="POST" action="{{ route('register.store') }}">@csrf
            <label class="field">Your name<input name="name" value="{{ old('name') }}" required autocomplete="name"></label>
            <label class="field">Email address<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com"></label>
            <label class="field">Location (optional)<input name="location" value="{{ old('location') }}" placeholder="Rajkot, Gujarat"></label>
            <div class="pair"><label class="field">Password<input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters"></label>
            <label class="field">Confirm password<input type="password" name="password_confirmation" required autocomplete="new-password"></label></div>
            <button class="btn btn--pen btn--full" type="submit">Create my account <x-icon name="arrow-right"/></button>
        </form>
        <p class="gate__switch">Already a member? <a href="{{ route('login') }}">Log in</a></p>
    </div></div>
</section>
@endsection
@section('footer')@include('partials.footer-quiet')@endsection
