@extends('layouts.account')
@section('title','Messages')
@section('heading','Messages')
@section('intro','Connect with people and discuss your skill exchange.')
@section('desk')
@if($conversations->count() > 0)
<div class="panel panel--list">
    @foreach($conversations as $conversation)
    @php
        $otherUser = $conversation->user_one_id === auth()->id() ? $conversation->userTwo : $conversation->userOne;
        $lastMessage = $conversation->messages->first();
        $unreadCount = $conversation->messages->where('sender_id', '!=', auth()->id())->whereNull('read_at')->count();
    @endphp
    <a href="{{ route('messages.show', $conversation) }}" @class(['row','row--link','is-unread' => $unreadCount > 0])>
        <x-avatar :user="$otherUser" size="lg"/>
        <div class="row__main">
            <strong class="row__title">{{ $otherUser->name }}</strong>
            @if($conversation->skillRequest?->skill)<span class="row__about">{{ $conversation->skillRequest->skill->title }}</span>@endif
            <p class="row__clip">@if($lastMessage)@if($lastMessage->sender_id === auth()->id())You: @endif{{ $lastMessage->message }}@else Start your conversation @endif</p>
        </div>
        @if($lastMessage)<time>{{ $lastMessage->created_at->diffForHumans() }}</time>@endif
        @if($unreadCount > 0)<span class="count" aria-label="{{ $unreadCount }} unread">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>@endif
    </a>
    @endforeach
</div>
@else<x-empty title="No conversations yet" :href="route('skills.index')" action="Explore skills">Once a skill request is accepted, you can start chatting with the skill owner and discuss your skill exchange.</x-empty>@endif
@endsection
