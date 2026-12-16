@extends('layouts.admin') @section('title','Edit skill') @section('page-heading','Edit skill')
@section('content')
<form class="panel panel--form stack" method="POST" action="{{ route('admin.skills.update',$skill) }}">@csrf @method('PUT') @include('partials.validation')
    <label class="field">Title<input name="title" value="{{ old('title',$skill->title) }}" required></label>
    <label class="field">Short description<input name="short_description" value="{{ old('short_description',$skill->short_description) }}" required></label>
    <label class="field">Description<textarea name="description" rows="8" required>{{ old('description',$skill->description) }}</textarea></label>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked($skill->is_active)><span>Keep this skill visible on the marketplace</span></label>
    <div class="actions"><a class="btn btn--line" href="{{ route('admin.skills.index') }}">Cancel</a><button class="btn btn--pen">Save skill</button></div>
</form>
@endsection
