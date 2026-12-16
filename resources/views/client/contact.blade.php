@extends('layouts.app')
@section('title','Contact')
@section('content')
<section class="hello paper-lilac"><div class="wrap hello__grid">
    <div class="hello__copy">
        <h1>Useful knowledge travels better between people.</h1>
        <p class="poster__lead">You don't need to be an expert to help someone, and you don't need a classroom to learn something valuable.</p>
        <h2>One skill in. One new skill out.</h2>
        <p>Offer a skill you genuinely know. Browse skills that interest you. When there's a fit, start a conversation and decide together how you want to learn.</p>
        <ul class="hello__points">
            <li><b>Create your profile</b>Tell people what you know and where you are.</li>
            <li><b>Discover a match</b>Search by category, format and experience level.</li>
            <li><b>Connect directly</b>Send a learning request with a little context.</li>
        </ul>
    </div>
    <div class="letter" id="write">
        <h2>Talk to the team</h2><p>Have a question, idea or feedback? We'd love to hear it.</p>
        @include('partials.validation')
        <form class="stack" method="POST" action="{{ route('contact.store') }}">@csrf
            <div class="pair"><label class="field">Name<input name="name" value="{{ old('name',auth()->user()->name ?? '') }}" required autocomplete="name"></label>
            <label class="field">Email<input type="email" name="email" value="{{ old('email',auth()->user()->email ?? '') }}" required autocomplete="email"></label></div>
            <label class="field">Subject<input name="subject" value="{{ old('subject') }}" required></label>
            <label class="field">Message<textarea name="message" rows="6" required>{{ old('message') }}</textarea></label>
            <button class="btn btn--pen btn--full">Send message <x-icon name="arrow-right"/></button>
        </form>
    </div>
</div></section>
@endsection
