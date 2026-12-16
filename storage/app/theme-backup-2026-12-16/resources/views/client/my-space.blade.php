<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Space - SkillBridge</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #faf9f6;
            color: #171717;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        .navbar {
            min-height: 84px;
            border-bottom: 1px solid #e7e4df;
            background: #fffefa;
            display: flex;
            align-items: center;
        }

        .nav-inner {
            width: 1280px;
            max-width: calc(100% - 48px);
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 700;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #181818;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .brand-name span {
            color: #6d3df5;
        }

        .nav-right {
            display: flex;
            align-items: center;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            font-size: 15px;
            font-weight: 600;
            color: #555;
            padding: 31px 0;
        }

        .nav-links a:hover,
        .nav-links .active {
            color: #111;
        }

        .nav-links .active {
            border-bottom: 2px solid #6d3df5;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: 25px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #eee7ff;
            color: #6339e9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 600;
        }

        .logout {
            color: #555;
            font-size: 14px;
            margin-left: 18px;
        }

        .logout:hover {
            color: #6d3df5;
        }

        .container {
            width: 1280px;
            max-width: calc(100% - 48px);
            margin: auto;
        }

        .hero {
            background: #f3f1eb;
            border-bottom: 1px solid #e7e4df;
            padding: 72px 0 68px;
        }

        .eyebrow {
            color: #7040f4;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        h1 {
            font-size: 55px;
            line-height: 1.05;
            margin: 0 0 18px;
            letter-spacing: -2px;
        }

        .hero p {
            font-size: 18px;
            color: #6b6b6b;
            margin: 0;
            max-width: 650px;
            line-height: 1.6;
        }

        .content {
            padding: 50px 0 100px;
        }

        /* ALERT */

        .alert {
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-success {
            background: #eaf8ef;
            color: #237342;
            border: 1px solid #ccebd6;
        }

        .alert-error {
            background: #fff0f0;
            color: #a83232;
            border: 1px solid #f0cccc;
        }

        /* STATS */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e1db;
            border-radius: 18px;
            padding: 25px;
        }

        .stat-label {
            color: #777;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 34px;
            font-weight: 800;
        }

        .stat-purple {
            color: #6d3df5;
        }

        .stat-green {
            color: #26824a;
        }

        .stat-orange {
            color: #c87819;
        }

        /* MAIN GRID */

        .grid {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 28px;
        }

        .card {
            background: white;
            border: 1px solid #e5e1db;
            border-radius: 20px;
            padding: 30px;
        }

        .card-title {
            font-size: 12px;
            letter-spacing: 2px;
            color: #7040f4;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .card h2 {
            font-size: 25px;
            margin: 0 0 24px;
        }

        /* REQUEST */

        .request {
            border-top: 1px solid #e8e5df;
            padding: 23px 0;
        }

        .request:first-of-type {
            border-top: 0;
            padding-top: 0;
        }

        .request:last-child {
            padding-bottom: 0;
        }

        .request-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .request h3 {
            margin: 0 0 8px;
            font-size: 17px;
        }

        .request-info {
            color: #777;
            font-size: 13px;
            line-height: 1.6;
        }

        .message {
            margin-top: 12px;
            padding: 13px 15px;
            background: #faf9f6;
            border-radius: 10px;
            color: #555;
            font-size: 13px;
            line-height: 1.6;
        }

        /* STATUS */

        .status {
            min-width: 92px;
            height: 32px;
            padding: 0 13px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .status-pending {
            background: #fff3dc;
            color: #a66a00;
        }

        .status-accepted {
            background: #e6f7ed;
            color: #257544;
        }

        .status-rejected {
            background: #ffeded;
            color: #a83c3c;
        }

        .status-completed {
            background: #eee7ff;
            color: #6339e9;
        }

        /* BUTTONS */

        .actions {
            display: flex;
            gap: 9px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 9px 14px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-accept {
            background: #181818;
            color: white;
        }

        .btn-reject {
            background: #f3eeee;
            color: #9b3b3b;
        }

        .btn-complete {
            background: #eee7ff;
            color: #6339e9;
        }

        /* MESSAGE BUTTON */

        .btn-message {
            background: #6d3df5;
            color: white;
        }

        .btn-message:hover {
            background: #5930d8;
        }

        .btn:hover {
            opacity: .88;
        }

        /* PROFILE CARD */

        .profile-card {
            background: #181818;
            color: white;
        }

        .profile-card .card-title {
            color: #a884ff;
        }

        .profile-big {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 25px 0;
        }

        .profile-big .avatar {
            width: 58px;
            height: 58px;
            font-size: 18px;
        }

        .profile-big h3 {
            margin: 0 0 5px;
            font-size: 19px;
        }

        .profile-big p {
            margin: 0;
            color: #aaa;
            font-size: 13px;
        }

        .dark-stat {
            border-top: 1px solid #333;
            padding: 19px 0;
            display: flex;
            justify-content: space-between;
        }

        .dark-stat span {
            color: #aaa;
            font-size: 14px;
        }

        .dark-stat strong {
            font-size: 19px;
        }

        .explore-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            padding: 13px 20px;
            border-radius: 10px;
            background: #6d3df5;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        .explore-btn:hover {
            background: #5930d8;
        }

        /* EMPTY */

        .empty {
            padding: 35px 20px;
            text-align: center;
            color: #777;
            border: 1px dashed #ddd8d0;
            border-radius: 14px;
        }

        .empty h3 {
            color: #333;
            margin-top: 0;
        }

        .empty p {
            font-size: 14px;
            line-height: 1.6;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {

            .nav-links {
                gap: 15px;
            }

            .profile-name,
            .logout {
                display: none;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {

            .nav-links {
                display: none;
            }

            .hero {
                padding: 55px 0;
            }

            h1 {
                font-size: 40px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .container {
                max-width: calc(100% - 30px);
            }

            .request-top {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header class="navbar">

    <div class="nav-inner">

        <!-- BRAND -->

        <a href="{{ route('home') }}" class="brand">

            <div class="brand-icon">
                S
            </div>

            <div class="brand-name">
                Skill<span>Bridge</span>
            </div>

        </a>


        <div class="nav-right">

            <nav class="nav-links">

                <a href="{{ route('home') }}">
                    Home
                </a>

                <a href="{{ route('skills.index') }}">
                    Explore skills
                </a>

                <a href="{{ route('contact') }}">
                    How it works
                </a>

                <a href="{{ route('my-space') }}" class="active">
                    My space
                </a>

                @if(auth()->user()->isAdmin())

                    <a href="{{ route('admin.dashboard') }}">
                        Admin
                    </a>

                @endif

            </nav>


            <!-- PROFILE -->

            <div class="profile">

                <div class="avatar">

                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}

                </div>

                <div class="profile-name">

                    {{ auth()->user()->name }}

                </div>

            </div>


            <!-- LOGOUT -->

            <form
                method="POST"
                action="{{ route('logout') }}"
                style="margin:0;"
            >

                @csrf

                <button
                    type="submit"
                    class="logout"
                    style="background:none;border:0;cursor:pointer;"
                >
                    Log out
                </button>

            </form>

        </div>

    </div>

</header>


<!-- HERO -->

<section class="hero">

    <div class="container">

        <div class="eyebrow">
            YOUR SKILLBRIDGE SPACE
        </div>

        <h1>
            Learn. Share.<br>
            Grow together.
        </h1>

        <p>
            Keep track of the skills you're learning,
            requests you've received, and the people
            you're connecting with.
        </p>

    </div>

</section>


<!-- CONTENT -->

<section class="content">

    <div class="container">


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif


        {{-- ERROR MESSAGE --}}

        @if(session('error'))

            <div class="alert alert-error">
                {{ session('error') }}
            </div>

        @endif


        {{-- VALIDATION ERRORS --}}

        @if($errors->any())

            <div class="alert alert-error">

                @foreach($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif


        <!-- STATS -->

        <div class="stats">

            <div class="stat-card">

                <div class="stat-label">
                    Pending requests
                </div>

                <div class="stat-number stat-orange">
                    {{ $pendingReceived }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Accepted learning
                </div>

                <div class="stat-number stat-green">
                    {{ $acceptedSent }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Completed learning
                </div>

                <div class="stat-number stat-purple">
                    {{ $completedSent }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Requests received
                </div>

                <div class="stat-number">
                    {{ $receivedRequests->count() }}
                </div>

            </div>

        </div>


        <!-- MAIN GRID -->

        <div class="grid">


            <!-- LEFT : SENT REQUESTS -->

            <div class="card">

                <div class="card-title">
                    Learning requests
                </div>

                <h2>
                    Skills you're learning
                </h2>


                @forelse($sentRequests as $request)

                    <div class="request">

                        <div class="request-top">

                            <div>

                                <h3>
                                    {{ $request->skill->title }}
                                </h3>

                                <div class="request-info">

                                    With

                                    <strong>
                                        {{ $request->owner->name }}
                                    </strong>

                                    @if($request->skill->category)

                                        · {{ $request->skill->category->name }}

                                    @endif

                                    <br>

                                    Sent
                                    {{ $request->created_at->diffForHumans() }}

                                </div>

                            </div>


                            <div>

                                <span class="status status-{{ $request->status }}">

                                    {{ $request->status }}

                                </span>

                            </div>

                        </div>


                        <div class="message">

                            {{ $request->message }}

                        </div>


                        {{-- MESSAGE BUTTON FOR ACCEPTED REQUEST --}}

                        @if($request->status === 'accepted')

                            <div class="actions">

                                <form
                                    action="{{ route('messages.start', $request) }}"
                                    method="POST"
                                    style="margin:0;"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-message"
                                    >
                                        Message →
                                    </button>

                                </form>

                            </div>

                        @endif

                    </div>

                @empty

                    <div class="empty">

                        <h3>
                            No learning requests yet
                        </h3>

                        <p>
                            Explore the SkillBridge community
                            and find something new to learn.
                        </p>

                        <a
                            href="{{ route('skills.index') }}"
                            class="explore-btn"
                        >
                            Explore skills →
                        </a>

                    </div>

                @endforelse

            </div>


            <!-- RIGHT -->

            <div>


                <!-- PROFILE -->

                <div class="card profile-card">

                    <div class="card-title">
                        My profile
                    </div>


                    <div class="profile-big">

                        <div class="avatar">

                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}

                        </div>

                        <div>

                            <h3>
                                {{ auth()->user()->name }}
                            </h3>

                            <p>
                                {{ auth()->user()->email }}
                            </p>

                        </div>

                    </div>


                    <div class="dark-stat">

                        <span>
                            Skills learning
                        </span>

                        <strong>
                            {{ $sentRequests->whereIn('status', ['pending', 'accepted'])->count() }}
                        </strong>

                    </div>


                    <div class="dark-stat">

                        <span>
                            Skills shared
                        </span>

                        <strong>
                            {{ auth()->user()->skills()->count() }}
                        </strong>

                    </div>


                    <div class="dark-stat">

                        <span>
                            Connections
                        </span>

                        <strong>
                            {{ $sentRequests->where('status', 'accepted')->count() + $receivedRequests->where('status', 'accepted')->count() }}
                        </strong>

                    </div>


                    <a
                        href="{{ route('skills.create') }}"
                        class="explore-btn"
                    >
                        Offer a skill →
                    </a>

                </div>


                <!-- RECEIVED REQUESTS -->

                <div
                    class="card"
                    style="margin-top:28px;"
                >

                    <div class="card-title">
                        Requests for your skills
                    </div>

                    <h2>
                        Incoming requests
                    </h2>


                    @forelse($receivedRequests as $request)

                        <div class="request">

                            <div class="request-top">

                                <div>

                                    <h3>
                                        {{ $request->skill->title }}
                                    </h3>

                                    <div class="request-info">

                                        From

                                        <strong>
                                            {{ $request->requester->name }}
                                        </strong>

                                        <br>

                                        {{ $request->created_at->diffForHumans() }}

                                    </div>

                                </div>


                                <span class="status status-{{ $request->status }}">

                                    {{ $request->status }}

                                </span>

                            </div>


                            <div class="message">

                                {{ $request->message }}

                            </div>


                            @if($request->status === 'pending')

                                <div class="actions">

                                    <!-- ACCEPT -->

                                    <form
                                        method="POST"
                                        action="{{ route('requests.update', $request) }}"
                                    >

                                        @csrf

                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="accepted"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-accept"
                                        >
                                            Accept
                                        </button>

                                    </form>


                                    <!-- REJECT -->

                                    <form
                                        method="POST"
                                        action="{{ route('requests.update', $request) }}"
                                    >

                                        @csrf

                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="rejected"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-reject"
                                        >
                                            Reject
                                        </button>

                                    </form>

                                </div>


                            @elseif($request->status === 'accepted')

                                <div class="actions">

                                    <!-- MESSAGE -->

                                    <form
                                        action="{{ route('messages.start', $request) }}"
                                        method="POST"
                                        style="margin:0;"
                                    >

                                        @csrf

                                        <button
                                            type="submit"
                                            class="btn btn-message"
                                        >
                                            Message →
                                        </button>

                                    </form>


                                    <!-- COMPLETE -->

                                    <form
                                        method="POST"
                                        action="{{ route('requests.update', $request) }}"
                                    >

                                        @csrf

                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="completed"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-complete"
                                        >
                                            Mark completed
                                        </button>

                                    </form>

                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="empty">

                            <h3>
                                No incoming requests
                            </h3>

                            <p>
                                When someone wants to learn
                                one of your skills, their request
                                will appear here.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</section>

</body>
</html>