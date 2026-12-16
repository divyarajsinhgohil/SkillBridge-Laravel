@extends('layouts.admin') @section('title','Edit user') @section('page-heading','Edit user')
@section('content')
<form class="panel panel--form stack" method="POST" action="{{ route('admin.users.update',$user) }}">@csrf @method('PUT') @include('partials.validation')
    <div class="pair">
        <label class="field">Name<input name="name" value="{{ old('name',$user->name) }}" required></label>
        <label class="field">Email<input type="email" name="email" value="{{ old('email',$user->email) }}" required></label>
        <label class="field">Role<select name="role"><option value="user" @selected($user->role==='user')>User</option><option value="admin" @selected($user->role==='admin')>Admin</option></select></label>
        <label class="field">Location<input name="location" value="{{ old('location',$user->location) }}"></label>
        <label class="field">New password (optional)<input type="password" name="password" autocomplete="new-password"></label>
        <label class="field">Confirm password<input type="password" name="password_confirmation" autocomplete="new-password"></label>
    </div>
    <div class="actions"><a class="btn btn--line" href="{{ route('admin.users.index') }}">Cancel</a><button class="btn btn--pen">Save changes</button></div>
</form>
@endsection
