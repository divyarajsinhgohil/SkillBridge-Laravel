@extends('layouts.admin') @section('title','Edit category') @section('page-heading','Edit category')
@section('content')
<form class="panel panel--form stack" method="POST" action="{{ route('admin.categories.update',$category) }}">@csrf @method('PUT') @include('partials.validation')
    <div class="pair"><label class="field">Name<input name="name" value="{{ old('name',$category->name) }}" required></label>
    <label class="field">Icon or emoji<input name="icon" value="{{ old('icon',$category->icon) }}" maxlength="20" required></label></div>
    <label class="field">Description<textarea name="description" rows="4">{{ old('description',$category->description) }}</textarea></label>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked($category->is_active)><span>Show this category publicly</span></label>
    <div class="actions"><a class="btn btn--line" href="{{ route('admin.categories.index') }}">Cancel</a><button class="btn btn--pen">Save category</button></div>
</form>
@endsection
