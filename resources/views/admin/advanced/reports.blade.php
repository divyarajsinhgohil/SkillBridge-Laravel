@extends('layouts.admin')
@section('title','Content reports')
@section('page-heading','Reports and moderation')
@section('content')
<div class="toolbar"><p>Review reports submitted by users. Use moderation notes to record the action taken.</p></div>
@forelse($reports as $report)
<article class="panel case">
    <div>
        <x-status :value="$report->status"/>
        <h2 style="margin-top:12px">{{ $report->reason }}</h2>
        <p class="quiet">Reported by {{ $report->reporter->name }}, {{ $report->created_at->format('j M Y, g:i A') }}</p>
        <p>@if($report->skill)Skill: <a href="{{ route('skills.show',$report->skill) }}">{{ $report->skill->title }}</a>@endif @if($report->reportedUser)by {{ $report->reportedUser->name }}@endif</p>
        @if($report->details)<p>{{ $report->details }}</p>@endif
    </div>
    <form class="stack" method="POST" action="{{ route('admin.reports.update',$report) }}">@csrf @method('PATCH')
        <label class="field">Status<select name="status">@foreach(['open','reviewing','resolved','dismissed'] as $status)<option value="{{ $status }}" @selected($report->status===$status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
        <label class="field">Admin notes<textarea name="admin_notes" rows="2" maxlength="2000">{{ $report->admin_notes }}</textarea></label>
        <div class="actions"><button class="btn btn--pen btn--sm">Save moderation</button></div>
    </form>
</article>
@empty<x-empty title="No reports found">There are no user reports to review.</x-empty>@endforelse
{{ $reports->links() }}
@endsection
