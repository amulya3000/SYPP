<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Floor Table Management</title>
    <style>
        :root {
            --bg: #edf3ff;
            --panel: #ffffff;
            --ink: #10203b;
            --muted: #6e7f9a;
            --available: #0b53ff;
            --reserved: #8b5cf6;
            --occupied: #f04f24;
            --danger: #c62828;
            --line: #d6e0f2;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 15% 20%, #dce8ff 0%, transparent 30%),
                radial-gradient(circle at 85% 80%, #d8f2ff 0%, transparent 35%),
                var(--bg);
        }

        .wrap {
            max-width: 1320px;
            margin: 20px auto;
            padding: 0 16px 20px;
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 16px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 12px 25px rgba(9, 40, 84, 0.08);
        }

        .sidebar { padding: 18px; }

        h1 {
            font-size: 22px;
            margin: 0 0 6px;
            letter-spacing: 0.3px;
        }

        .subtitle {
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 14px;
        }

        .flash {
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .ok { background: #e9f9ef; color: #196a33; border: 1px solid #c5ecd0; }
        .error { background: #fff0f0; color: #9e2b2b; border: 1px solid #f4c0c0; }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }

        .stat {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 8px;
            text-align: center;
            background: #f7faff;
        }

        .stat b { display: block; font-size: 20px; line-height: 1.1; }
        .stat span { color: var(--muted); font-size: 12px; }

        .create-title {
            margin: 0 0 10px;
            font-size: 16px;
        }

        .create-form {
            display: grid;
            gap: 8px;
        }

        input[type="text"] {
            width: 100%;
            border: 1px solid #c4d2ec;
            border-radius: 10px;
            padding: 10px 12px;
            background: #fff;
        }

        button {
            border: 0;
            border-radius: 10px;
            padding: 10px 12px;
            color: #fff;
            cursor: pointer;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .btn-create { background: #0f7b48; }
        .btn-delete { background: var(--danger); font-size: 12px; padding: 6px 8px; width: 100%; }
        .btn-save { background: #1d4ed8; font-size: 12px; padding: 7px 10px; }
        .btn-cancel-reservation { background: #b91c1c; font-size: 12px; padding: 7px 10px; }

        .map-panel { padding: 14px; overflow: auto; }

        .map-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .map-title {
            margin: 0;
            font-size: 18px;
            letter-spacing: 0.25px;
        }

        .legend {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--muted);
        }

        .dot {
            width: 12px;
            height: 12px;
            display: inline-block;
            border-radius: 2px;
            margin-right: 6px;
            vertical-align: middle;
        }

        .map {
            min-width: 760px;
            min-height: 640px;
            border: 1px dashed #c7d4ec;
            border-radius: 12px;
            background: linear-gradient(180deg, #f7faff 0%, #eff5ff 100%);
            padding: 14px;
            display: grid;
            grid-template-columns: repeat(8, minmax(72px, 1fr));
            grid-template-rows: repeat(8, 72px);
            gap: 10px;
        }

        .table-card {
            border-radius: 8px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 8px;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.22);
        }

        .available { background: var(--available); }
        .reserved { background: var(--reserved); }
        .occupied { background: var(--occupied); }

        .table-name {
            font-size: 14px;
            font-weight: 700;
            margin: 0;
            text-align: center;
        }

        .table-status {
            font-size: 11px;
            text-transform: uppercase;
            opacity: 0.95;
            margin: 0;
            text-align: center;
        }

        .manage-section {
            margin-top: 16px;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px;
            background: #fff;
        }

        .manage-title {
            margin: 0 0 10px;
            font-size: 16px;
        }

        .manage-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        .manage-table th,
        .manage-table td {
            border-bottom: 1px solid var(--line);
            padding: 8px 6px;
            text-align: left;
            vertical-align: middle;
            font-size: 13px;
        }

        .status-form {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        .status-form select {
            border: 1px solid #c4d2ec;
            border-radius: 8px;
            padding: 7px 8px;
            background: #fff;
            font-size: 12px;
            min-width: 120px;
        }

        @media (max-width: 1024px) {
            .wrap { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    @php
        $totalTables = $tables->count();
        $occupiedTables = $tables->where('status', 'occupied')->count();
        $reservedTables = $tables->where('status', 'reserved')->count();
        $availableTables = $tables->where('status', 'available')->count();
        $positions = [
            [1, 1], [2, 1], [3, 1], [4, 1], [5, 1], [6, 1],
            [2, 2], [3, 2], [4, 2], [5, 2], [6, 2], [7, 2],
            [1, 3], [2, 3], [3, 3], [6, 3], [7, 3], [8, 3],
            [1, 4], [2, 4], [3, 4], [4, 4], [7, 4], [8, 4],
            [1, 5], [2, 5], [3, 5], [4, 5], [7, 5], [8, 5],
            [2, 6], [3, 6], [4, 6], [5, 6], [6, 6], [7, 6],
            [2, 7], [3, 7], [4, 7], [5, 7], [6, 7], [7, 7],
        ];
    @endphp

    <div class="wrap">
        <aside class="panel sidebar">
            <h1>Floor Table UI</h1>
            <p class="subtitle">Admin table map with live status colors and quick delete.</p>

            @if(session('success'))
                <div class="flash ok">{{ session('success') }}</div>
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

            <div class="stats">
                <div class="stat"><b>{{ $totalTables }}</b><span>Total</span></div>
                <div class="stat"><b>{{ $availableTables }}</b><span>Available</span></div>
                <div class="stat"><b>{{ $reservedTables }}</b><span>Reserved</span></div>
                <div class="stat"><b>{{ $occupiedTables }}</b><span>Occupied</span></div>
            </div>

            <h3 class="create-title">Create New Table</h3>
            <form class="create-form" method="POST" action="{{ route('admin.tables.store') }}">
                @csrf
                <input
                    type="text"
                    name="table_number"
                    placeholder="Table Number (e.g. 21)"
                    value="{{ old('table_number') }}"
                    required
                >
                <button class="btn-create" type="submit">Create Table</button>
            </form>
        </aside>

        <main class="panel map-panel">
            <div class="map-head">
                <h2 class="map-title">Dining Floor Map</h2>
                <div class="legend">
                    <span><i class="dot" style="background: var(--available);"></i>Available</span>
                    <span><i class="dot" style="background: var(--reserved);"></i>Reserved</span>
                    <span><i class="dot" style="background: var(--occupied);"></i>Occupied</span>
                </div>
            </div>

            <div class="map">
                @forelse($tables as $table)
                    @php
                        $index = $loop->index;
                        $slot = $positions[$index] ?? [($index % 8) + 1, intdiv($index, 8) + 1];
                        $statusClass = in_array($table->status, ['available', 'reserved', 'occupied'], true)
                            ? $table->status
                            : 'available';
                    @endphp
                    <div
                        class="table-card {{ $statusClass }}"
                        style="grid-column: {{ $slot[0] }}; grid-row: {{ $slot[1] }};"
                        title="Table {{ $table->table_number }} - {{ ucfirst($table->status) }}"
                    >
                        <p class="table-name">{{ $table->table_number }}</p>
                        <p class="table-status">{{ $table->status }}</p>

                        <form method="POST" action="{{ route('admin.tables.destroy', $table->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" type="submit" onclick="return confirm('Delete table {{ $table->table_number }}?')">
                                Delete
                            </button>
                        </form>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; color: var(--muted); text-align: center; margin-top: 60px;">
                        No tables yet. Create your first table from the left panel.
                    </div>
                @endforelse
            </div>

            <section class="manage-section">
                <h3 class="manage-title">Advanced Table Controls (Admin Full Rights)</h3>
                <table class="manage-table">
                    <thead>
                        <tr>
                            <th>Table</th>
                            <th>Current Status</th>
                            <th>Reserved By</th>
                            <th>Update / Reserve</th>
                            <th>Cancel Reservation</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tables as $table)
                            <tr>
                                <td><b>{{ $table->table_number }}</b></td>
                                <td>{{ ucfirst($table->status) }}</td>
                                <td>{{ $table->reservedBy?->name ?? '-' }}</td>
                                <td>
                                    <form class="status-form" method="POST" action="{{ route('admin.tables.updateStatus', $table->id) }}">
                                        @csrf
                                        <select name="status" required>
                                            <option value="available" {{ $table->status === 'available' ? 'selected' : '' }}>Available</option>
                                            <option value="reserved" {{ $table->status === 'reserved' ? 'selected' : '' }}>Reserved</option>
                                            <option value="occupied" {{ $table->status === 'occupied' ? 'selected' : '' }}>Occupied</option>
                                        </select>
                                        <select name="reserved_by_user_id">
                                            <option value="">Select customer (for reserved)</option>
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->id }}" {{ (int) $table->reserved_by_user_id === (int) $customer->id ? 'selected' : '' }}>
                                                    {{ $customer->name }} ({{ $customer->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <button class="btn-save" type="submit">Save</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.tables.cancelReservation', $table->id) }}">
                                        @csrf
                                        <button class="btn-cancel-reservation" type="submit">Cancel Reservation</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.tables.destroy', $table->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-delete" type="submit" onclick="return confirm('Delete table {{ $table->table_number }}?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">No tables available.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html>
