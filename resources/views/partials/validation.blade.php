@if($errors->any())
<div class="notice notice--error" role="alert">
    <strong>Please fix the following:</strong>
    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
