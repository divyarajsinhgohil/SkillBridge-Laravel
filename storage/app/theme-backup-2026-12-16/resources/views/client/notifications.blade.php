<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifications | SkillBridge</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f7f8fc;
            color: #172033;
        }

        .navbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e8eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #5b4bdb;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            text-decoration: none;
            color: #5c6375;
            font-size: 15px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #5b4bdb;
        }

        .notification-link {
            position: relative;
            font-size: 22px !important;
        }

        .badge {
            position: absolute;
            top: -10px;
            right: -13px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            min-width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 86%;
            max-width: 1000px;
            margin: 55px auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 34px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #737b8c;
        }

        .mark-all {
            border: none;
            background: #5b4bdb;
            color: white;
            padding: 12px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
        }

        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .notification {
            background: white;
            border: 1px solid #e7e9f0;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 18px;
            transition: .2s;
        }

        .notification:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(30, 35, 70, .07);
        }

        .notification.unread {
            border-left: 4px solid #5b4bdb;
            background: #faf9ff;
        }

        .icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #eeeafe;
            color: #5b4bdb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }

        .content {
            flex: 1;
        }

        .content h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .content p {
            color: #656d7d;
            line-height: 1.5;
        }

        .time {
            margin-top: 7px;
            font-size: 12px;
            color: #9ba1af;
        }

        .read-btn {
            border: 1px solid #dddfea;
            background: white;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .empty {
            background: white;
            border: 1px solid #e7e9f0;
            border-radius: 18px;
            padding: 70px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .empty h2 {
            margin-bottom: 8px;
        }

        .empty p {
            color: #7b8291;
        }

        @media (max-width: 768px) {

            .navbar {
                padding: 0 5%;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a:not(.notification-link) {
                display: none;
            }

            .container {
                width: 92%;
            }

            .page-header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .notification {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">

    <a href="{{ route('home') }}" class="logo">
        SkillBridge
    </a>

    <div class="nav-links">

        <a href="{{ route('home') }}">
            Home
        </a>

        <a href="{{ route('skills.index') }}">
            Explore Skills
        </a>

        <a href="{{ route('my-space') }}">
            My Space
        </a>

        <a href="{{ route('notifications.index') }}"
           class="notification-link"
           title="Notifications">

            🔔

            @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="badge">
                    {{ auth()->user()->unreadNotifications->count() }}
                </span>
            @endif

        </a>

    </div>

</nav>


<main class="container">

    <div class="page-header">

        <div>
            <h1>Notifications</h1>

            <p>
                Stay updated with your SkillBridge activity.
            </p>
        </div>

        @if(auth()->user()->unreadNotifications->count() > 0)

            <form method="POST"
                  action="{{ route('notifications.read-all') }}">

                @csrf

                <button class="mark-all">
                    Mark all as read
                </button>

            </form>

        @endif

    </div>


    @if(session('success'))

        <div style="
            background:#ecfdf5;
            color:#047857;
            padding:14px 18px;
            border-radius:10px;
            margin-bottom:20px;
        ">
            {{ session('success') }}
        </div>

    @endif


    @if($notifications->count())

        <div class="notification-list">

            @foreach($notifications as $notification)

                <div class="notification
                    {{ is_null($notification->read_at) ? 'unread' : '' }}">

                    <div class="icon">
                        🔔
                    </div>

                    <div class="content">

                        <h3>
                            SkillBridge Update
                        </h3>

                        <p>
                            {{ $notification->data['message'] ?? 'You have a new notification.' }}
                        </p>

                        <div class="time">
                            {{ $notification->created_at->diffForHumans() }}
                        </div>

                    </div>

                    @if(is_null($notification->read_at))

                        <form method="POST"
                              action="{{ route('notifications.read', $notification->id) }}">

                            @csrf

                            <button class="read-btn">
                                Mark read
                            </button>

                        </form>

                    @endif

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">

            <div class="empty-icon">
                🔔
            </div>

            <h2>
                You're all caught up!
            </h2>

            <p>
                New learning requests and updates will appear here.
            </p>

        </div>

    @endif

</main>

</body>
</html>