<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        :root {
            --bg: #f1f5fb;
            --panel: #ffffff;
            --ink: #13243f;
            --muted: #58708f;
            --line: #d6e0ee;
            --brand: #0b5fff;
            --ok: #0f8c4a;
            --warn: #d97706;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: radial-gradient(circle at top right, #e6f0ff 0%, transparent 40%), var(--bg);
        }

        .layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background: #0f1f38;
            color: #dce6f7;
            padding: 24px 16px;
            border-right: 1px solid #22385c;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 20px;
            color: #fff;
        }

        .menu {
            display: grid;
            gap: 8px;
        }

        .menu a {
            text-decoration: none;
            color: #dce6f7;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #142b4d;
            border-color: #274a80;
        }

        .logout button {
            width: 100%;
            margin-top: 20px;
            padding: 10px;
            border: 0;
            border-radius: 10px;
            background: #e11d48;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .main {
            padding: 22px;
        }

        .topbar {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 26px;
        }

        .topbar p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .pill {
            background: #e8f1ff;
            color: #174ea6;
            border: 1px solid #bfd6ff;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 14px;
        }

        .stat-card span {
            color: var(--muted);
            font-size: 13px;
        }

        .stat-card b {
            display: block;
            margin-top: 6px;
            font-size: 24px;
        }

        .quick {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .quick a {
            text-decoration: none;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
            color: var(--ink);
        }

        .quick a h3 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        .quick a p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .boards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .board {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 14px;
        }

        .board h3 {
            margin: 0 0 10px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            text-align: left;
            padding: 8px;
            border-bottom: 1px solid #e5edf8;
        }

        th {
            color: var(--muted);
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            border-radius: 999px;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .role-admin { background: #dbeafe; color: #1d4ed8; }
        .role-employee { background: #dcfce7; color: #166534; }
        .role-customer { background: #fef3c7; color: #92400e; }

        .footer-note {
            margin-top: 14px;
            color: var(--muted);
            font-size: 13px;
        }

        .flash {
            margin-bottom: 12px;
            background: #e8f8ee;
            border: 1px solid #bde8cb;
            color: #17643a;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
        }

        .pending-note {
            color: #9a3412;
            font-weight: 700;
        }

        .approve-btn {
            border: 0;
            border-radius: 8px;
            background: #1d7c45;
            color: #fff;
            font-size: 12px;
            padding: 6px 10px;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 1100px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .quick { grid-template-columns: 1fr; }
            .boards { grid-template-columns: 1fr; }
        }

        @media (max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar { border-right: 0; border-bottom: 1px solid #22385c; }
        }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <p class="brand">Mitho Khana Admin</p>
        <nav class="menu">
            <a class="active" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.tables.index') }}">Manage Tables</a>
            <a href="{{ route('home') }}">Public Website</a>
        </nav>
        <form class="logout" action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="main">
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash" style="background:#fff1f2;border-color:#fecdd3;color:#9f1239;">{{ session('error') }}</div>
        @endif

        <div class="topbar">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Welcome back, {{ auth()->user()->name }}. Here is your live business overview.</p>
            </div>
            <span class="pill">Today Orders: {{ $todayOrderItems }}</span>
        </div>

        <section class="stats">
            <article class="stat-card"><span>Total Users</span><b>{{ $totalUsers }}</b></article>
            <article class="stat-card"><span>Employees</span><b>{{ $totalEmployees }}</b></article>
            <article class="stat-card"><span>Pending Approval Requests</span><b class="pending-note">{{ $pendingUsersCount }}</b></article>
            <article class="stat-card"><span>Customers</span><b>{{ $totalCustomers }}</b></article>
            <article class="stat-card"><span>Total Sales</span><b>Rs. {{ number_format($totalSales, 0) }}</b></article>
            <article class="stat-card"><span>Total Tables</span><b>{{ $totalTables }}</b></article>
            <article class="stat-card"><span>Occupied Tables</span><b style="color: var(--warn)">{{ $occupiedTables }}</b></article>
            <article class="stat-card"><span>Available Tables</span><b style="color: var(--ok)">{{ $availableTables }}</b></article>
            <article class="stat-card"><span>Reserved Tables</span><b style="color: #6d28d9">{{ $reservedTables }}</b></article>
            <article class="stat-card"><span>Order Items</span><b>{{ $totalOrderItems }}</b></article>
        </section>

        <section class="quick">
            <a href="{{ route('admin.tables.index') }}">
                <h3>Table Management</h3>
                <p>Create, organize, and remove tables based on floor operations.</p>
            </a>
            <a href="{{ route('services') }}">
                <h3>Service Page Preview</h3>
                <p>View what customers see on public service offerings.</p>
            </a>
            <a href="{{ route('contact') }}">
                <h3>Contact & Leads</h3>
                <p>Review contact page details used for reservation inquiries.</p>
            </a>
        </section>

        <section class="board" style="margin-bottom: 12px;">
            <h3>Pending Customer & Employee Requests</h3>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Requested At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingUsers as $pendingUser)
                        <tr>
                            <td>{{ $pendingUser->name }}</td>
                            <td>{{ $pendingUser->email }}</td>
                            <td><span class="badge role-{{ $pendingUser->role }}">{{ $pendingUser->role }}</span></td>
                            <td>{{ $pendingUser->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.approve', $pendingUser->id) }}">
                                    @csrf
                                    <button class="approve-btn" type="submit">Approve</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No pending approval requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="board" style="margin-bottom: 12px;">
            <h3>Pending Table Reservation Requests</h3>
            <table>
                <thead>
                    <tr>
                        <th>Table</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Requested At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingReservationRequests as $reservationRequest)
                        <tr>
                            <td>{{ optional($reservationRequest->table)->table_number ?? '-' }}</td>
                            <td>{{ optional($reservationRequest->customer)->name ?? '-' }}</td>
                            <td>{{ optional($reservationRequest->customer)->email ?? '-' }}</td>
                            <td>{{ $reservationRequest->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.reservation_requests.approve', $reservationRequest->id) }}">
                                    @csrf
                                    <button class="approve-btn" type="submit">Approve</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No pending reservation requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="board" style="margin-bottom: 12px;">
            <h3>Stock Quantity Table (Admin Only)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Menu Item</th>
                        <th>Price</th>
                        <th>Stock Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menuItems as $menuItem)
                        <tr>
                            <td>{{ $menuItem->name }}</td>
                            <td>Rs. {{ number_format((float) $menuItem->price, 0) }}</td>
                            <td>{{ $menuItem->stock_quantity }}</td>
                            <td>
                                @if(! $menuItem->is_active)
                                    <span class="badge" style="background:#64748b;">Inactive</span>
                                @elseif($menuItem->stock_quantity < 1)
                                    <span class="badge" style="background:#b91c1c;">Out of Stock</span>
                                @elseif($menuItem->stock_quantity <= 5)
                                    <span class="badge" style="background:#d97706;">Low Stock</span>
                                @else
                                    <span class="badge" style="background:#166534;">In Stock</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No menu items found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="board" style="margin-bottom: 12px;">
            <h3>Stock Alert Messages</h3>
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Item</th>
                        <th>Requested</th>
                        <th>Available</th>
                        <th>By Employee</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockAlerts as $alert)
                        <tr>
                            <td>{{ $alert->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ optional($alert->menuItem)->name ?? '-' }}</td>
                            <td>{{ $alert->requested_quantity }}</td>
                            <td>{{ $alert->available_quantity }}</td>
                            <td>{{ optional($alert->createdBy)->name ?? '-' }}</td>
                            <td>{{ $alert->message }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No stock alerts yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="boards">
            <article class="board">
                <h3>Recent Users</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge role-{{ $user->role }}">{{ $user->role }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </article>

            <article class="board">
                <h3>Recent Order Items</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Table</th>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>{{ optional($order->table)->table_number ?? '-' }}</td>
                                <td>{{ $order->item_name }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>Rs. {{ number_format($order->quantity * (float) $order->price, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No order items found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </article>
        </section>

        <p class="footer-note">Operational summary updates automatically as users, tables, and order items change.</p>
    </main>
</div>
</body>
</html>
