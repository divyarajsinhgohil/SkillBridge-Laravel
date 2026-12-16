@extends('layouts.admin') @section('title','Users') @section('page-heading','Users')
@section('content')
<div class="toolbar"><form class="seek" role="search"><input name="q" value="{{ request('q') }}" placeholder="Search name or email" aria-label="Search users"><button class="btn btn--toner" aria-label="Search"><x-icon name="search"/></button></form>
<a class="btn btn--pen" href="{{ route('admin.users.create') }}"><x-icon name="plus"/> Add user</a></div>
<div class="sheet-wrap"><table class="sheet"><thead><tr><th>User</th><th>Role</th><th>Location</th><th>Joined</th><th><span class="sr">Actions</span></th></tr></thead><tbody>
@foreach($users as $user)
<tr><td><div class="who"><x-avatar :user="$user"/><div><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small></div></div></td>
<td data-label="Role"><x-status :value="$user->role === 'admin' ? 'completed' : 'user'">{{ ucfirst($user->role) }}</x-status></td>
<td data-label="Location">{{ $user->location ?: 'Not set' }}</td><td data-label="Joined">{{ $user->created_at->format('j M Y') }}</td>
<td><div class="do"><a class="link" href="{{ route('admin.users.edit',$user) }}" aria-label="Edit {{ $user->name }}">Edit</a><form method="POST" action="{{ route('admin.users.destroy',$user) }}" onsubmit="return confirm('Delete this user?')">@csrf @method('DELETE')<button aria-label="Delete {{ $user->name }}">Delete</button></form></div></td></tr>
@endforeach
</tbody></table></div>
{{ $users->links() }}
@endsection
