@extends('layouts.admin') @section('title','Categories') @section('page-heading','Categories')
@section('content')
<div class="toolbar"><p>Organize the marketplace into clear interests. Each category gets its own paper colour automatically.</p><a class="btn btn--pen" href="{{ route('admin.categories.create') }}"><x-icon name="plus"/> Add category</a></div>
<div class="sheet-wrap"><table class="sheet"><thead><tr><th>Category</th><th>Description</th><th class="num">Skills</th><th>Status</th><th><span class="sr">Actions</span></th></tr></thead><tbody>
@foreach($categories as $category)
<tr><td><div class="who"><span class="glyph paper-{{ $category->paper() }}">{{ $category->icon }}</span><strong>{{ $category->name }}</strong></div></td>
<td data-label="About">{{ \Illuminate\Support\Str::limit($category->description,55) }}</td><td class="num" data-label="Skills">{{ $category->skills_count }}</td>
<td data-label="Status"><x-status :value="$category->is_active ? 'accepted' : 'rejected'">{{ $category->is_active ? 'Active' : 'Hidden' }}</x-status></td>
<td><div class="do"><a class="link" href="{{ route('admin.categories.edit',$category) }}" aria-label="Edit {{ $category->name }}">Edit</a><form method="POST" action="{{ route('admin.categories.destroy',$category) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button aria-label="Delete {{ $category->name }}">Delete</button></form></div></td></tr>
@endforeach
</tbody></table></div>
{{ $categories->links() }}
@endsection
