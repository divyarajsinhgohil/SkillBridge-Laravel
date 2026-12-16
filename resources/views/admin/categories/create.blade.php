@extends('layouts.admin') @section('title','Add category') @section('page-heading','Add category')
@section('content')
<form class="panel panel--form stack" method="POST" action="{{ route('admin.categories.store') }}">@csrf @include('partials.validation')
    <div class="pair"><label class="field">Name<input name="name" value="{{ old('name') }}" placeholder="Technology" required></label>
    <label class="field">Icon or emoji<input name="icon" value="{{ old('icon','✦') }}" maxlength="20" required></label></div>
    <label class="field">Description<textarea name="description" rows="4">{{ old('description') }}</textarea></label>
    <label class="check"><input type="checkbox" name="is_active" value="1" checked><span>Show this category publicly</span></label>
    <div class="actions"><a class="btn btn--line" href="{{ route('admin.categories.index') }}">Cancel</a><button class="btn btn--pen">Create category</button></div>
</form>
@endsection
