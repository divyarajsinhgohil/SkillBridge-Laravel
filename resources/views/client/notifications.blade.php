@extends('layouts.account')
@section('title','Notifications')
@section('heading','Notifications')
@section('intro','Stay updated with your SkillBridge activity.')
@section('head-action')
@if(auth()->user()->unreadNotifications->count() > 0)<form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="btn btn--line"><x-icon name="check-double"/> Mark all as read</button></form>@endif
@endsection
@section('desk')
@if($notifications->count())
<div class="panel panel--list">
    @foreach($notifications as $notification)
    @php
        $data = $notification->data; $type = $data['type'] ?? '';
        $isMessage = $type === 'message_received';
        $text = $data['message'] ?? ($isMessage ? ($data['sender_name'] ?? 'Someone').' sent you a message'.(! empty($data['skill_name']) ? ' about "'.$data['skill_name'].'".' : '.') : 'You have a new notification.');
        $link = $isMessage && ! empty($data['conversation_id']) ? route('messages.show',$data['conversation_id']) : (str_starts_with($type,'request_') ? route('my-space') : null);
        $icon = ['message_received'=>'chat','request_received'=>'inbox','request_accepted'=>'check','request_rejected'=>'close','request_completed'=>'medal'][$type] ?? 'bell';
    @endphp
    <div @class(['row','is-unread' => is_null($notification->read_at)])>
        <span class="row__icon"><x-icon :name="$icon"/></span>
        <div class="row__main">@if($link)<a href="{{ $link }}"><strong>{{ $text }}</strong></a>@else<strong>{{ $text }}</strong>@endif @if($isMessage && ! empty($data['message_preview']))<p>{{ $data['message_preview'] }}</p>@endif<time>{{ $notification->created_at->diffForHumans() }}</time></div>
        @if(is_null($notification->read_at))<form method="POST" action="{{ route('notifications.read', $notification->id) }}">@csrf<button class="btn btn--line btn--sm">Mark read</button></form>@endif
    </div>
    @endforeach
</div>
@else<x-empty title="You're all caught up">New learning requests and updates will appear here.</x-empty>@endif
@endsection
