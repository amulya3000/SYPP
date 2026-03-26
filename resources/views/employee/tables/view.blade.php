<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>View Tables</title>
    <style>
        :root {
            --bg: #eef2f8;
            --card: #dfdfdf;
            --text: #0f1b34;
            --line: #bcc8d8;
            --ok: #2d52d0;
            --reserved: #8b5cf6;
            --busy: #ec6508;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            background: radial-gradient(circle at top right, #f6f8fd 0%, #eaf0f9 45%, #e4ecf7 100%);
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            gap: 12px;
            flex-wrap: wrap;
        }

        h1 {
            margin: 0;
            font-size: 28px;
        }

        .subtitle {
            margin: 6px 0 0;
            color: #3f4d67;
            font-size: 14px;
        }

        .nav-link {
            text-decoration: none;
            color: #fff;
            background: #0f766e;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
            font-weight: 700;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
            gap: 14px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 10px 16px rgba(15, 27, 52, 0.08);
        }

        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            gap: 10px;
        }

        .name {
            margin: 0;
            font-size: 42px;
            line-height: 1;
            letter-spacing: 0.2px;
        }

        .badge {
            font-size: 14px;
            border-radius: 999px;
            padding: 8px 14px;
            color: #fff;
            font-weight: 800;
            text-transform: uppercase;
        }

        .available { background: var(--ok); }
        .reserved { background: var(--reserved); }
        .occupied { background: var(--busy); }

        .hint {
            margin: 0;
            font-size: 14px;
            color: #44526b;
        }

        .orders {
            margin: 10px 0 0;
            padding-left: 18px;
            color: #1f2937;
            font-size: 14px;
        }

        .orders li {
            margin-bottom: 6px;
        }

        .mini-invoice {
            margin-top: 10px;
            border: 1px dashed #93a2b9;
            border-radius: 10px;
            background: #f8fafd;
            padding: 10px;
            font-size: 13px;
        }

        .mini-invoice h5 {
            margin: 0 0 4px;
            font-size: 14px;
        }

        .mini-id {
            margin: 0 0 8px;
            font-size: 11px;
            color: #475569;
        }

        .mini-line {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 4px;
        }

        .mini-total {
            border-top: 1px solid #cdd8e7;
            margin-top: 8px;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
            font-weight: 800;
        }

        @media (max-width: 600px) {
            .name { font-size: 32px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <h1>View Tables</h1>
                <p class="subtitle">Only viewing table status and existing items.</p>
            </div>
            <a class="nav-link" href="{{ route('employee.dashboard') }}">Back to Dashboard</a>
        </div>

        <div class="grid">
            @forelse($tables as $table)
                @php
                    $tableTotal = $table->orderItems->sum(function ($item) {
                        return $item->quantity * (float) ($item->price ?? 0);
                    });
                @endphp
                <div class="card">
                    <div class="head">
                        <h3 class="name">Table {{ $table->table_number }}</h3>
                        <span class="badge {{ in_array($table->status, ['available', 'reserved', 'occupied'], true) ? $table->status : 'available' }}">
                            {{ $table->status }}
                        </span>
                    </div>

                    @if($table->status === 'occupied')
                        @if($table->orderItems->count())
                            <ul class="orders">
                                @foreach($table->orderItems as $item)
                                    <li>{{ $item->item_name }} x {{ $item->quantity }} @ Rs. {{ number_format((float) ($item->price ?? 0), 0) }}</li>
                                @endforeach
                            </ul>

                            <div class="mini-invoice">
                                <h5>Small Invoice</h5>
                                <p class="mini-id">INV-T{{ $table->table_number }}-{{ now()->format('His') }}</p>
                                @foreach($table->orderItems as $item)
                                    @php $lineTotal = $item->quantity * (float) ($item->price ?? 0); @endphp
                                    <div class="mini-line">
                                        <span>{{ $item->item_name }} (x{{ $item->quantity }})</span>
                                        <span>Rs. {{ number_format($lineTotal, 0) }}</span>
                                    </div>
                                @endforeach
                                <div class="mini-total">
                                    <span>Total</span>
                                    <span>Rs. {{ number_format($tableTotal, 0) }}</span>
                                </div>
                            </div>
                        @else
                            <p class="hint">No order items added yet.</p>
                        @endif
                    @else
                        <p class="hint">This table is currently {{ $table->status }}.</p>
                    @endif
                </div>
            @empty
                <p>No tables found. Ask admin to create tables first.</p>
            @endforelse
        </div>
    </div>
</body>
</html>
