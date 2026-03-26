<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .notif-box {
            margin-bottom: 20px;
            padding: 14px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }
        .notif-box h3 {
            margin: 0 0 10px;
        }
        .notif-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 8px;
        }
        .notif-item {
            padding: 10px 12px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .notif-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: flex-start;
        }
        .notif-title {
            margin: 0 0 3px;
            font-weight: 700;
        }
        .notif-meta {
            margin: 0;
            font-size: 12px;
            color: #64748b;
        }
        .notif-remove {
            border: 0;
            background: #dc2626;
            color: #fff;
            border-radius: 6px;
            padding: 6px 10px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .flash {
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 14px;
            font-size: 14px;
        }
        .success {
            background: #e9f9ef;
            color: #166534;
            border: 1px solid #c8ebd2;
        }
        .card a {
            text-decoration: none;
            color: inherit;
        }
        .card {
            padding: 20px;
            border-radius: 10px;
            background: #f4f4f4;
            transition: 0.3s;
            cursor: pointer;
        }
        .card:hover {
            background: #e0e0e0;
            transform: scale(1.02);
        }
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .notif-dropdown {
            position: relative;
        }
        .notif-toggle {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            position: relative;
            padding: 5px;
        }
        .notif-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: #ef4444;
            color: #fff;
            border-radius: 50%;
            font-size: 11px;
            font-weight: bold;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .notif-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 40px;
            width: 340px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            z-index: 100;
            padding: 14px;
        }
        .notif-menu.show {
            display: block;
        }
        .notif-box-inner {
            margin: 0;
            border: none;
            padding: 0;
        }
        .notif-box-inner h3 {
            margin: 0 0 12px;
            font-size: 16px;
        }
        .notif-list-inner {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 5px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Employee Dashboard</h2>

    <div class="nav-actions">
        <!-- Notification Dropdown -->
        <div class="notif-dropdown">
            <button type="button" class="notif-toggle" onclick="document.getElementById('notif-menu').classList.toggle('show')">
                🔔
                @if(isset($notifications) && $notifications->count())
                    <span class="notif-badge">{{ $notifications->count() }}</span>
                @endif
            </button>
            <div id="notif-menu" class="notif-menu">
                <div class="notif-box-inner">
                    <h3>Notifications</h3>
                    @if(isset($notifications) && $notifications->count())
                        <ul class="notif-list notif-list-inner">
                            @foreach($notifications as $notification)
                                <li class="notif-item">
                                    <div class="notif-row">
                                        <div>
                                            <p class="notif-title">{{ $notification->data['title'] ?? 'New notification' }}</p>
                                            <p style="margin:2px 0; font-size:13px;">{{ $notification->data['message'] ?? '' }}</p>
                                            <p class="notif-meta">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>

                                        <form action="{{ route('employee.notifications.remove', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="notif-remove">Clear</button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="font-size: 14px; color: #64748b; margin: 0;">No new notifications.</p>
                    @endif
                </div>
            </div>
        </div>

        <form action="/logout" method="POST" style="margin: 0;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    <div class="card-grid">
        <a href="{{ route('employee.tables.view') }}">
            <div class="card">
                <h3>View Tables</h3>
                <p>Only view table status and details.</p>
            </div>
        </a>
        <a href="{{ route('employee.tables.index') }}">
            <div class="card">
                <h3>Take Orders</h3>
                <p>Mark occupied tables and add order items.</p>
            </div>
        </a>
    </div>

</div>

</body>
</html>
