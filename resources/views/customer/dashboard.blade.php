<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <style>
        :root {
            --bg: #f4f8ff;
            --panel: #fff;
            --line: #d5e2f3;
            --ink: #11233e;
            --muted: #5f7390;
            --available: #2563eb;
            --reserved: #7c3aed;
            --occupied: #ef4444;
            --top: #1f2937;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: radial-gradient(circle at top right, #eaf1ff 0%, transparent 38%), var(--bg);
        }

        .bar {
            background: var(--top);
            color: #fff;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .bar nav {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .bar a,
        .bar button {
            border: 0;
            background: #334155;
            color: #fff;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
        }

        .bar button { background: #ef4444; font-weight: 700; }

        .wrap {
            max-width: 1100px;
            margin: 22px auto;
            padding: 0 16px 20px;
        }

        .intro {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 12px;
        }

        .intro h2 { margin: 0 0 6px; }
        .intro p { margin: 0; color: var(--muted); }

        .flash {
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-size: 14px;
            border: 1px solid transparent;
        }
        .flash.success {
            background: #e9f9ef;
            border-color: #c8ebd2;
            color: #166534;
        }
        .flash.error {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #9f1239;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 12px;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px;
        }

        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .head h3 {
            margin: 0;
            font-size: 24px;
        }

        .badge {
            color: #fff;
            border-radius: 999px;
            padding: 5px 10px;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 800;
        }

        .available { background: var(--available); }
        .reserved { background: var(--reserved); }
        .occupied { background: var(--occupied); }

        .orders {
            margin: 10px 0 0;
            padding-left: 18px;
            color: #1f2937;
            font-size: 14px;
        }

        .orders li { margin-bottom: 6px; }

        .total {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #b9c8dc;
            display: flex;
            justify-content: space-between;
            font-weight: 800;
        }

        .muted { color: var(--muted); font-size: 14px; }
        .btn-invoice {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            background: #1d4ed8;
            color: #fff;
            border-radius: 8px;
            padding: 8px 11px;
            font-size: 13px;
            font-weight: 700;
        }

        .section {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 12px;
        }

        .section h3 {
            margin: 0 0 10px;
        }

        .req-table,
        .fb-table {
            width: 100%;
            border-collapse: collapse;
        }

        .req-table th,
        .req-table td,
        .fb-table th,
        .fb-table td {
            border-bottom: 1px solid #e0e8f4;
            text-align: left;
            padding: 8px 6px;
            font-size: 14px;
        }

        .status-pill {
            color: #fff;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
        }
        .status-pending { background: #d97706; }
        .status-approved { background: #2563eb; }
        .status-rejected { background: #dc2626; }
        .status-cancelled { background: #6b7280; }

        .btn-cancel {
            border: 0;
            padding: 6px 10px;
            border-radius: 8px;
            background: #dc2626;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            font-size: 12px;
        }

        .feedback-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 8px;
        }

        .feedback-form textarea,
        .feedback-form select,
        .feedback-form button {
            width: 100%;
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
        }

        .feedback-form textarea,
        .feedback-form select {
            border: 1px solid #c9d8eb;
            background: #fff;
        }

        .feedback-form textarea {
            grid-column: 1 / -1;
            min-height: 90px;
            resize: vertical;
        }

        .feedback-form button {
            border: 0;
            background: #1d4ed8;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 700px) {
            .feedback-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="bar">
        <strong>Customer Dashboard</strong>
        <nav>
            <a href="{{ route('customer.tables.index') }}">Reserve Table</a>
            <a href="{{ route('services') }}">Website Services</a>
            <form method="POST" action="{{ url('/logout') }}" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </div>

    <div class="wrap">
        @if(session('success'))
            <div class="flash success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="flash error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="intro">
            <h2>Welcome, {{ auth()->user()->name }}</h2>
            <p>These are your reserved/active tables. Orders added by employees are visible here automatically.</p>
        </section>

        <section class="section">
            <h3>My Reservation Requests</h3>
            <table class="req-table">
                <thead>
                    <tr>
                        <th>Table</th>
                        <th>Status</th>
                        <th>Requested At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservationRequests as $reservationRequest)
                        @php $canCancel = in_array($reservationRequest->status, ['pending', 'approved'], true); @endphp
                        <tr>
                            <td>{{ optional($reservationRequest->table)->table_number ?? '-' }}</td>
                            <td>
                                <span class="status-pill status-{{ $reservationRequest->status }}">
                                    {{ $reservationRequest->status }}
                                </span>
                            </td>
                            <td>{{ $reservationRequest->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @if($canCancel)
                                    <form method="POST" action="{{ route('customer.reservations.cancel', $reservationRequest->id) }}">
                                        @csrf
                                        <button class="btn-cancel" type="submit">Cancel</button>
                                    </form>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No reservation requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="grid">
            @forelse($tables as $table)
                @php
                    $tableTotal = $table->orderItems->sum(function ($item) {
                        return $item->quantity * (float) ($item->price ?? 0);
                    });
                @endphp
                <article class="card">
                    <div class="head">
                        <h3>Table {{ $table->table_number }}</h3>
                        <span class="badge {{ in_array($table->status, ['available','reserved','occupied'], true) ? $table->status : 'available' }}">
                            {{ $table->status }}
                        </span>
                    </div>

                    @if($table->orderItems->count())
                        <ul class="orders">
                            @foreach($table->orderItems as $item)
                                <li>{{ $item->item_name }} x {{ $item->quantity }} @ Rs. {{ number_format((float) ($item->price ?? 0), 0) }}</li>
                            @endforeach
                        </ul>
                        <div class="total">
                            <span>Total</span>
                            <span>Rs. {{ number_format($tableTotal, 0) }}</span>
                        </div>
                        <a class="btn-invoice" href="{{ route('customer.tables.invoice', $table->id) }}">View My Invoice</a>
                    @else
                        <p class="muted">No food order added yet by employee for this table.</p>
                    @endif
                </article>
            @empty
                <article class="card">
                    <p class="muted">No table linked to your account yet. Reserve a table first from the Reserve Table page.</p>
                </article>
            @endforelse
        </section>

        <section class="section">
            <h3>Submit Feedback & Rating</h3>
            <form class="feedback-form" method="POST" action="{{ route('customer.feedback.submit') }}">
                @csrf
                <select name="table_id">
                    <option value="">General Feedback (No table selected)</option>
                    @foreach($reservationRequests->where('status', 'approved')->unique('table_id') as $reservationRequest)
                        <option value="{{ $reservationRequest->table_id }}" {{ (string) old('table_id') === (string) $reservationRequest->table_id ? 'selected' : '' }}>
                            Table {{ optional($reservationRequest->table)->table_number ?? $reservationRequest->table_id }}
                        </option>
                    @endforeach
                </select>

                <select name="rating" required>
                    <option value="">Select Rating</option>
                    <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 - Excellent</option>
                    <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 - Very Good</option>
                    <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 - Good</option>
                    <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 - Fair</option>
                    <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 - Poor</option>
                </select>

                <textarea name="feedback_text" placeholder="Write your feedback..." required>{{ old('feedback_text') }}</textarea>
                <button type="submit">Submit Feedback</button>
            </form>
        </section>

        <section class="section">
            <h3>My Recent Feedback</h3>
            <table class="fb-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Table</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feedbacks as $feedback)
                        <tr>
                            <td>{{ $feedback->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $feedback->table ? 'Table '.$feedback->table->table_number : 'General' }}</td>
                            <td>{{ $feedback->rating }}/5</td>
                            <td>{{ $feedback->feedback_text }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No feedback submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
