<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Messages | SkillBridge</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f6f8fc;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
        }

        /* NAVBAR */

        .top-navbar {
            height: 72px;
            background: #ffffff;
            border-bottom: 1px solid #e8ecf3;
        }

        .navbar-inner {
            max-width: 1180px;
            height: 100%;
            margin: auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
        }

        .brand {
            text-decoration: none;
            font-size: 24px;
            font-weight: 800;
            color: #635bff;
            letter-spacing: -0.5px;
        }

        .nav-links {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-link-custom {
            text-decoration: none;
            color: #667085;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link-custom:hover {
            color: #635bff;
        }

        .nav-icon {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667085;
            text-decoration: none;
            background: #f8f9fc;
        }

        .nav-icon:hover {
            color: #635bff;
        }

        .message-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 20px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-name {
            font-size: 14px;
            font-weight: 700;
        }

        /* PAGE */

        .page-wrapper {
            max-width: 1050px;
            margin: 48px auto;
            padding: 0 20px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-title {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 7px;
            letter-spacing: -1px;
        }

        .page-subtitle {
            color: #7b8497;
            margin: 0;
            font-size: 15px;
        }

        /* CONVERSATION */

        .conversation-card {
            display: block;
            background: #ffffff;
            border: 1px solid #e8ecf3;
            border-radius: 18px;
            padding: 19px;
            margin-bottom: 13px;
            color: inherit;
            text-decoration: none;
            transition: .2s ease;
        }

        .conversation-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(20, 30, 55, .08);
            border-color: #ddd9ff;
        }

        .conversation-content {
            display: flex;
            align-items: center;
        }

        .avatar {
            width: 54px;
            height: 54px;
            min-width: 54px;
            border-radius: 50%;
            background: linear-gradient(135deg, #eeeaff, #ddd9ff);
            color: #635bff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 20px;
            margin-right: 16px;
        }

        .conversation-main {
            flex: 1;
            min-width: 0;
        }

        .conversation-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .person-name {
            font-size: 16px;
            font-weight: 800;
            margin: 0;
        }

        .message-time {
            color: #98a0b0;
            font-size: 12px;
            white-space: nowrap;
        }

        .skill-name {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 4px;
            color: #635bff;
            font-size: 12px;
            font-weight: 700;
        }

        .last-message {
            color: #7b8497;
            font-size: 13px;
            margin-top: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .unread-count {
            min-width: 23px;
            height: 23px;
            padding: 0 7px;
            border-radius: 20px;
            background: #635bff;
            color: white;
            font-size: 11px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 12px;
        }

        .arrow {
            color: #b0b7c5;
            margin-left: 15px;
        }

        /* EMPTY */

        .empty-card {
            background: white;
            border: 1px solid #e8ecf3;
            border-radius: 22px;
            padding: 75px 25px;
            text-align: center;
        }

        .empty-icon {
            width: 85px;
            height: 85px;
            border-radius: 24px;
            margin: 0 auto 22px;
            background: #f0eeff;
            color: #635bff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        .empty-title {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .empty-text {
            color: #7b8497;
            max-width: 480px;
            margin: 0 auto 25px;
            font-size: 14px;
        }

        .explore-btn {
            background: #635bff;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 11px 20px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        .explore-btn:hover {
            background: #5148e8;
            color: white;
        }

        /* MOBILE */

        @media (max-width: 700px) {

            .nav-links {
                gap: 10px;
            }

            .nav-link-custom {
                display: none;
            }

            .user-name {
                display: none;
            }

            .page-title {
                font-size: 28px;
            }

            .conversation-card {
                padding: 15px;
            }

            .avatar {
                width: 45px;
                height: 45px;
                min-width: 45px;
                font-size: 17px;
                margin-right: 12px;
            }

            .message-time {
                font-size: 10px;
            }

            .arrow {
                display: none;
            }

        }

    </style>

</head>

<body>

<nav class="top-navbar">

    <div class="navbar-inner">

        <a href="{{ route('home') }}"
           class="brand">
            SkillBridge
        </a>

        <div class="nav-links">

            <a href="{{ url('/explore-skills') }}"
               class="nav-link-custom">
                Explore
            </a>

            <a href="{{ route('my-space') }}"
               class="nav-link-custom">
                My Space
            </a>

            <a href="{{ route('messages.index') }}"
               class="nav-icon">

                <i class="bi bi-chat-dots fs-5"></i>

                @php
                    $unreadMessages = auth()->user()->unreadMessagesCount();
                @endphp

                @if($unreadMessages > 0)

                    <span class="message-badge">
                        {{ $unreadMessages > 99 ? '99+' : $unreadMessages }}
                    </span>

                @endif

            </a>

            <a href="{{ route('notifications.index') }}"
               class="nav-icon">

                <i class="bi bi-bell fs-5"></i>

            </a>

            <span class="user-name">
                {{ auth()->user()->name }}
            </span>

        </div>

    </div>

</nav>


<main class="page-wrapper">

    <div class="page-header">

        <h1 class="page-title">
            Messages
        </h1>

        <p class="page-subtitle">
            Connect with people and discuss your skill exchange.
        </p>

    </div>


    @if($conversations->count() > 0)

        @foreach($conversations as $conversation)

            @php

                $otherUser = $conversation->user_one_id === auth()->id()
                    ? $conversation->userTwo
                    : $conversation->userOne;

                $lastMessage = $conversation->messages->first();

                $unreadCount = $conversation->messages
                    ->where('sender_id', '!=', auth()->id())
                    ->whereNull('read_at')
                    ->count();

            @endphp


            <a href="{{ route('messages.show', $conversation) }}"
               class="conversation-card">

                <div class="conversation-content">

                    <div class="avatar">

                        {{ strtoupper(substr($otherUser->name, 0, 1)) }}

                    </div>


                    <div class="conversation-main">

                        <div class="conversation-top">

                            <h5 class="person-name">
                                {{ $otherUser->name }}
                            </h5>

                            @if($lastMessage)

                                <span class="message-time">
                                    {{ $lastMessage->created_at->diffForHumans() }}
                                </span>

                            @endif

                        </div>


                        @if($conversation->skillRequest?->skill)

                            <div class="skill-name">

                                <i class="bi bi-lightbulb"></i>

                                {{ $conversation->skillRequest->skill->title }}

                            </div>

                        @endif


                        <div class="last-message">

                            @if($lastMessage)

                                @if($lastMessage->sender_id === auth()->id())
                                    You:
                                @endif

                                {{ $lastMessage->message }}

                            @else

                                Start your conversation...

                            @endif

                        </div>

                    </div>


                    @if($unreadCount > 0)

                        <span class="unread-count">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>

                    @endif


                    <i class="bi bi-chevron-right arrow"></i>

                </div>

            </a>

        @endforeach

    @else

        <div class="empty-card">

            <div class="empty-icon">

                <i class="bi bi-chat-heart"></i>

            </div>

            <h2 class="empty-title">
                No conversations yet
            </h2>

            <p class="empty-text">
                Once a skill request is accepted, you can start chatting
                with the skill owner and discuss your skill exchange.
            </p>

            <a href="{{ url('/explore-skills') }}"
               class="explore-btn">

                <i class="bi bi-search me-1"></i>

                Explore Skills

            </a>

        </div>

    @endif

</main>

</body>
</html>