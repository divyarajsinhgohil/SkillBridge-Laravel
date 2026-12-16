@extends('layouts.admin') @section('title','Skills') @section('page-heading','Skills')
@section('content')
<div class="toolbar"><form class="seek" role="search"><input name="q" value="{{ request('q') }}" placeholder="Search skills" aria-label="Search skills"><button class="btn btn--toner" aria-label="Search"><x-icon name="search"/></button></form><p>Open a listing and tick “visible” to approve it.</p></div>
<div class="sheet-wrap"><table class="sheet"><thead><tr><th>Skill</th><th>Owner</th><th>Category</th><th>Status</th><th><span class="sr">Actions</span></th></tr></thead><tbody>
@foreach($skills as $skill)
<tr><td><div class="who"><span class="glyph paper-{{ $skill->category->paper() }}">{{ $skill->category->icon }}</span><div><strong>{{ \Illuminate\Support\Str::limit($skill->title,44) }}</strong><small>{{ \Illuminate\Support\Str::limit($skill->short_description,60) }}</small></div></div></td>
<td data-label="Owner">{{ $skill->user->name }}</td><td data-label="Category">{{ $skill->category->name }}</td>
<td data-label="Status"><x-status :value="$skill->is_active ? 'accepted' : 'pending'">{{ $skill->is_active ? 'Live' : 'Hidden' }}</x-status></td>
<td><div class="do"><a class="link" href="{{ route('admin.skills.edit',$skill) }}" aria-label="Edit {{ $skill->title }}">Edit</a><form method="POST" action="{{ route('admin.skills.destroy',$skill) }}" onsubmit="return confirm('Delete this skill?')">@csrf @method('DELETE')<button aria-label="Delete {{ $skill->title }}">Delete</button></form></div></td></tr>
@endforeach
</tbody></table></div>
{{ $skills->links() }}
@endsection
