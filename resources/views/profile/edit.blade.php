@extends('layouts.account')
@section('title','Profile settings')
@section('heading','Make it easier to connect')
@section('intro','Tell the community a little about the person behind the skills.')
@section('desk')
<div class="settings">
    @include('partials.validation')
    <section class="settings__row"><div><h2>Profile details</h2><p>Your name, location and bio appear on every flyer you put up.</p></div>
        <form class="panel stack" method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
            <div class="pair"><label class="field">Name<input name="name" value="{{ old('name',$user->name) }}" required autocomplete="name"></label>
            <label class="field">Email<input type="email" name="email" value="{{ old('email',$user->email) }}" required autocomplete="email"></label>
            <label class="field">Location<input name="location" value="{{ old('location',$user->location) }}"></label>
            <label class="field">Avatar URL (optional)<input type="url" name="avatar" value="{{ old('avatar',$user->avatar) }}" placeholder="https://"></label></div>
            <label class="field">Bio<textarea name="bio" rows="6" maxlength="1000" placeholder="What do you love learning or teaching?">{{ old('bio',$user->bio) }}</textarea></label>
            <div class="actions"><button class="btn btn--pen" type="submit">Save profile</button></div>
        </form></section>
    <section class="settings__row"><div><h2>Change password</h2><p>Use at least 8 characters.</p></div>
        <form class="panel stack" method="POST" action="{{ route('profile.password') }}">@csrf @method('PUT')
            <label class="field">Current password<input type="password" name="current_password" required autocomplete="current-password"></label>
            <div class="pair"><label class="field">New password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
            <label class="field">Confirm new password<input type="password" name="password_confirmation" required autocomplete="new-password"></label></div>
            <div class="actions"><button class="btn btn--toner" type="submit">Update password</button></div>
        </form></section>
</div>
@endsection
