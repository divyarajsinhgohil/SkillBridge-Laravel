<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Chat | SkillBridge</title>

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
            background: #f5f7fb;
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
            max-width: 1100px;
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
        }

        .back-btn {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #f5f6fa;
            color: #667085;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            margin-right: 15px;
        }

        .back-btn:hover {
            background: #eeeaff;
            color: #635bff;
        }

        .nav-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #f7f8fb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667085;
            text-decoration: none;
        }

        /* CHAT */

        .chat-wrapper {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .chat-card {
            height: calc(100vh - 145px);
            min-height: 600px;
            max-height: 760px;
            background: #ffffff;
            border-radius: 22px;
            border: 1px solid #e5e9f1;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(25, 35, 55, .07);
            display: flex;
            flex-direction: column;
        }

        /* HEADER */

        .chat-header {
            padding: 18px 24px;
            border-bottom: 1px solid #edf0f5;
            background: #ffffff;
        }

        .user-avatar {
            width: 49px;
            height: 49px;
            min-width: 49px;
            border-radius: 50%;
            background: linear-gradient(135deg, #eeeaff, #ddd9ff);
            color: #635bff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            font-weight: 800;
            margin-right: 14px;
        }

        .user-name {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .online-status {
            font-size: 12px;
            color: #8a93a4;
        }

        .skill-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-left: auto;
            background: #f0eeff;
            color: #635bff;
            border-radius: 20px;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: 700;
        }

        /* BODY */

        .chat-body {
            flex: 1;
            overflow-y: auto;
            padding: 28px;
            background:
                radial-gradient(circle at 10% 10%, rgba(99,91,255,.025), transparent 30%),
                #f8f9fc;
        }

        .date-divider {
            text-align: center;
            margin: 8px 0 25px;
        }

        .date-divider span {
            background: #e9ecf3;
            color: #8a93a4;
            font-size: 10px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 20px;
        }

        .message-row {
            display: flex;
            margin-bottom: 17px;
        }

        .message-row.mine {
            justify-content: flex-end;
        }

        .message-bubble {
            max-width: 68%;
            padding: 12px 15px;
            background: #ffffff;
            border: 1px solid #e5e9f1;
            border-radius: 17px;
            border-bottom-left-radius: 5px;
            box-shadow: 0 3px 10px rgba(20,30,50,.03);
        }

        .message-row.mine .message-bubble {
            background: #635bff;
            color: #ffffff;
            border: none;
            border-bottom-left-radius: 17px;
            border-bottom-right-radius: 5px;
        }

        .message-text {
            font-size: 14px;
            line-height: 1.55;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .message-meta {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
            margin-top: 5px;
            font-size: 10px;
            opacity: .6;
        }

        .empty-chat {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .empty-chat-icon {
            width: 75px;
            height: 75px;
            margin: auto;
            border-radius: 22px;
            background: #eeeaff;
            color: #635bff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        /* FOOTER */

        .chat-footer {
            padding: 15px 18px;
            background: #ffffff;
            border-top: 1px solid #edf0f5;
        }

        .message-form {
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }

        .message-input {
            flex: 1;
            min-height: 48px;
            max-height: 120px;
            resize: none;
            border: 1px solid #dfe4ec;
            border-radius: 14px;
            padding: 13px 15px;
            font-size: 14px;
            outline: none;
        }

        .message-input:focus {
            border-color: #635bff;
            box-shadow: 0 0 0 3px rgba(99,91,255,.09);
        }

        .send-btn {
            width: 49px;
            height: 49px;
            min-width: 49px;
            border: none;
            border-radius: 14px;
            background: #635bff;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            cursor: pointer;
        }

        .send-btn:hover {
            background: #5148e8;
        }

        .alert-message {
            padding: 8px 12px;
            margin-bottom: 10px;
            border-radius: 10px;
            font-size: 13px;
        }

        /* MOBILE */

        @media (max-width: 700px) {

            .top-navbar {
                height: 65px;
            }

            .chat-wrapper {
                margin: 15px auto;
                padding: 0 10px;
            }

            .chat-card {
                height: calc(100vh - 95px);
                min-height: 500px;
                border-radius: 16px;
            }

            .chat-header {
                padding: 14px;
            }

            .skill-badge {
                display: none;
            }

            .chat-body {
                padding: 18px 13px;
            }

            .message-bubble {
                max-width: 82%;
            }

            .message-text {
                font-size: 13px;
            }

            .brand {
                font-size: 21px;
            }

        }

    </style>

</head>


<body>


<nav class="top-navbar">

    <div class="navbar-inner">

        <a href="{{ route('messages.index') }}"
           class="back-btn">

            <i class="bi bi-arrow-left"></i>

        </a>

        <a href="{{ route('home') }}"
           class="brand">

            SkillBridge

        </a>


        <div class="nav-right">

            <a href="{{ route('notifications.index') }}"
               class="nav-icon">

                <i class="bi bi-bell fs-5"></i>

            </a>

        </div>

    </div>

</nav>



<div class="chat-wrapper">

    <div class="chat-card">


        {{-- CHAT HEADER --}}

        <div class="chat-header">

            @php

                $otherUser = $conversation->user_one_id === auth()->id()
                    ? $conversation->userTwo
                    : $conversation->userOne;

            @endphp


            <div class="d-flex align-items-center">

                <div class="user-avatar">

                    {{ strtoupper(substr($otherUser->name, 0, 1)) }}

                </div>


                <div>

                    <div class="user-name">

                        {{ $otherUser->name }}

                    </div>

                    <div class="online-status">

                        SkillBridge member

                    </div>

                </div>


                @if($conversation->skillRequest?->skill)

                    <div class="skill-badge">

                        <i class="bi bi-lightbulb"></i>

                        {{ $conversation->skillRequest->skill->title }}

                    </div>

                @endif

            </div>

        </div>



        {{-- CHAT BODY --}}

        <div class="chat-body"
             id="chatBody">


            @if($messages->count() > 0)

                <div class="date-divider">

                    <span>
                        Conversation
                    </span>

                </div>


                @foreach($messages as $message)

                    <div class="message-row
                        {{ $message->sender_id === auth()->id() ? 'mine' : '' }}">

                        <div class="message-bubble">

                            <div class="message-text">

                                {{ $message->message }}

                            </div>


                            <div class="message-meta">

                                {{ $message->created_at->format('h:i A') }}


                                @if($message->sender_id === auth()->id())

                                    @if($message->read_at)

                                        <i class="bi bi-check2-all"></i>

                                    @else

                                        <i class="bi bi-check2"></i>

                                    @endif

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach


            @else

                <div class="empty-chat">

                    <div>

                        <div class="empty-chat-icon mb-3">

                            <i class="bi bi-chat-heart"></i>

                        </div>


                        <h5 class="fw-bold">
                            Start the conversation
                        </h5>


                        <p class="text-muted small mb-0">

                            Say hello and discuss your skill exchange.

                        </p>

                    </div>

                </div>

            @endif


        </div>



        {{-- CHAT FOOTER --}}

        <div class="chat-footer">


            @if(session('success'))

                <div class="alert alert-success alert-message">

                    <i class="bi bi-check-circle me-1"></i>

                    {{ session('success') }}

                </div>

            @endif


            @if($errors->any())

                <div class="alert alert-danger alert-message">

                    {{ $errors->first('message') }}

                </div>

            @endif


            <form
                action="{{ route('messages.send', $conversation) }}"
                method="POST"
                class="message-form">

                @csrf


                <textarea
                    name="message"
                    id="messageInput"
                    class="message-input"
                    rows="1"
                    maxlength="2000"
                    placeholder="Write a message..."
                    required></textarea>


                <button
                    type="submit"
                    class="send-btn"
                    title="Send message">

                    <i class="bi bi-send-fill"></i>

                </button>

            </form>


            <div class="text-muted mt-2"
                 style="font-size:10px;">

                Press Enter to send • Shift + Enter for a new line

            </div>

        </div>


    </div>

</div>



<script>

    const chatBody = document.getElementById('chatBody');

    if (chatBody) {

        chatBody.scrollTop = chatBody.scrollHeight;

    }


    const input = document.getElementById('messageInput');

    if (input) {

        input.addEventListener('keydown', function(event) {

            if (
                event.key === 'Enter' &&
                !event.shiftKey
            ) {

                event.preventDefault();

                this.closest('form').submit();

            }

        });


        input.addEventListener('input', function() {

            this.style.height = 'auto';

            this.style.height =
                Math.min(this.scrollHeight, 120) + 'px';

        });

    }

</script>


</body>

</html>