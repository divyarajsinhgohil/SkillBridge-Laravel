@extends('layouts.admin') @section('title','Add user') @section('page-heading','Add user')
@section('content')
<form class="panel panel--form stack" method="POST" action="{{ route('admin.users.store') }}">@csrf @include('partials.validation')
    <div class="pair">
        <label class="field">Name<input name="name" value="{{ old('name') }}" required></label>
        <label class="field">Email<input type="email" name="email" value="{{ old('email') }}" required></label>
        <label class="field">Role<select name="role"><option value="user">User</option><option value="admin" @selected(old('role')==='admin')>Admin</option></select></label>
        <label class="field">Location<input name="location" value="{{ old('location') }}"></label>
        <label class="field">Password<input type="password" name="password" required autocomplete="new-password"></label>
        <label class="field">Confirm password<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
    </div>
    <div class="actions"><a class="btn btn--line" href="{{ route('admin.users.index') }}">Cancel</a><button class="btn btn--pen">Create user</button></div>
</form>
@endsection
