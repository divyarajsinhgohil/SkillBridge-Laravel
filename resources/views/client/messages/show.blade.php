@extends('layouts.account')
@php $otherUser = $conversation->user_one_id === auth()->id() ? $conversation->userTwo : $conversation->userOne; @endphp
@section('title','Chat with '.$otherUser->name)
@section('desk-class','desk--chat')
@section('desk')
<section class="chat">
    <header class="chat__head">
        <a class="icon-btn" href="{{ route('messages.index') }}" aria-label="Back to messages"><x-icon name="arrow-left"/></a>
        <x-avatar :user="$otherUser"/>
        <div><h1>{{ $otherUser->name }}</h1><p>{{ $otherUser->location ?: 'SkillBridge member' }}</p></div>
        @if($conversation->skillRequest?->skill)<a class="chat__about paper-{{ $conversation->skillRequest->skill->category->paper() }}" href="{{ route('skills.show',$conversation->skillRequest->skill) }}">{{ $conversation->skillRequest->skill->title }}</a>@endif
    </header>
    <div class="chat__body" id="chatBody" data-chat>
        @forelse($messages as $message)
            @php
                $day = $message->created_at->isToday() ? 'Today' : ($message->created_at->isYesterday() ? 'Yesterday' : $message->created_at->format('j F Y'));
                $isNewDay = ($lastDay ?? null) !== $day; $lastDay = $day;
            @endphp
            @if($isNewDay)<p class="chat__day">{{ $day }}</p>@endif
            <div @class(['bubble','is-me' => $message->sender_id === auth()->id()])>
                <p>{{ $message->message }}</p>
                <span>{{ $message->created_at->format('g:i A') }}@if($message->sender_id === auth()->id())<x-icon :name="$message->read_at ? 'check-double' : 'check'" size="16"/><span class="sr">{{ $message->read_at ? 'Read' : 'Sent' }}</span>@endif</span>
            </div>
        @empty
            <div class="chat__empty"><h2>Start the conversation</h2><p>Say hello and discuss your skill exchange.</p></div>
        @endforelse
    </div>
    <footer class="chat__foot">
        @if($errors->any())<p class="error-text" role="alert">{{ $errors->first('message') }}</p>@endif
        <form action="{{ route('messages.send', $conversation) }}" method="POST">@csrf
            <textarea name="message" id="messageInput" rows="1" maxlength="2000" placeholder="Write a message" aria-label="Message" required data-chat-input></textarea>
            <button type="submit" class="btn btn--pen" aria-label="Send message"><x-icon name="send"/></button>
        </form>
        <small>Press Enter to send, Shift + Enter for a new line</small>
    </footer>
</section>
@endsection
