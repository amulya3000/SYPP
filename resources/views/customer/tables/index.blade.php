<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Table Status</title>
    <style>
        :root {
            --bg: #f4f8ff;
            --panel: #ffffff;
            --line: #d7e3f3;
            --ink: #11233e;
            --muted: #5e7390;
            --available: #1f6dff;
            --reserved: #a855f7;
            --occupied: #ef4444;
            --btn: #1e3a8a;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: radial-gradient(circle at 85% 15%, #eaf1ff 0%, transparent 40%), var(--bg);
            color: var(--ink);
        }

        .wrap {
            max-width: 1100px;
            margin: 26px auto;
            padding: 0 16px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        h1 { margin: 0; font-size: 30px; }

        .muted { margin: 6px 0 0; color: var(--muted); font-size: 14px; }

        .nav {
            text-decoration: none;
            color: #fff;
            background: #0f766e;
            border-radius: 10px;
            padding: 10px 12px;
            font-weight: 700;
            font-size: 14px;
        }

        .flash {
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .ok { background: #e8f8ed; color: #166534; border: 1px solid #b7e6c5; }
        .bad { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(255px, 1fr));
            gap: 12px;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 14px;
            box-shadow: 0 8px 20px rgba(13, 37, 76, 0.08);
        }

        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            gap: 8px;
        }

        .name {
            margin: 0;
            font-size: 24px;
            line-height: 1;
        }

        .badge {
            color: #fff;
            border-radius: 999px;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            padding: 6px 10px;
        }

        .available { background: var(--available); }
        .reserved { background: var(--reserved); }
        .occupied { background: var(--occupied); }

        .note {
            margin: 0 0 12px;
            color: var(--muted);
            font-size: 13px;
            min-height: 34px;
        }

        .reserve-btn {
            width: 100%;
            border: 0;
            border-radius: 10px;
            background: var(--btn);
            color: #fff;
            padding: 10px 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .reserve-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="top">
            <div>
                <h1>Table Status & Reservation</h1>
                <p class="muted">View all table structures. Send reservation request for available tables (admin approval required).</p>
            </div>
            <a class="nav" href="{{ route('customer.dashboard') }}">Back to Dashboard</a>
        </div>

        @if(session('success'))
            <div class="flash ok">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="flash bad">{{ session('error') }}</div>
        @endif

        <div class="grid">
            @forelse($tables as $table)
                <article class="card">
                    <div class="head">
                        <h3 class="name">Table {{ $table->table_number }}</h3>
                        <span class="badge {{ $table->status }}">{{ $table->status }}</span>
                    </div>

                    @if($table->status === 'available')
                        <p class="note">This table is open for reservation now.</p>
                    @elseif($table->status === 'reserved')
                        <p class="note">Reserved{{ $table->reservedBy ? ' by '.$table->reservedBy->name : '' }}.</p>
                    @else
                        <p class="note">This table is currently occupied.</p>
                    @endif

                    <form method="POST" action="{{ route('customer.tables.reserve', $table->id) }}">
                        @csrf
                        <button class="reserve-btn" type="submit" {{ $table->status === 'available' ? '' : 'disabled' }}>
                            {{ $table->status === 'available' ? 'Request Reservation' : 'Not Available' }}
                        </button>
                    </form>
                </article>
            @empty
                <p>No tables found yet. Please check later.</p>
            @endforelse
        </div>
    </div>
</body>
</html>
