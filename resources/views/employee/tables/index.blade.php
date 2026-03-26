<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Employee Tables</title>
    <style>
        :root {
            --bg: #eef2f8;
            --card: #dfdfdf;
            --text: #0f1b34;
            --line: #bcc8d8;
            --ok: #2d52d0;
            --reserved: #8b5cf6;
            --busy: #ec6508;
            --dark: #1e2d43;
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

        .flash {
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 14px;
            font-size: 14px;
        }

        .success { background: #e9f9ef; color: #166534; border: 1px solid #c8ebd2; }
        .error { background: #fff1f2; color: #9f1239; border: 1px solid #fecdd3; }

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

        .status-form button,
        .order-form button {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 14px;
            color: #fff;
            cursor: pointer;
            font-weight: 800;
            font-size: 20px;
        }

        .btn-occupy { background: var(--busy); }
        .btn-release { background: var(--ok); }
        .btn-order { background: var(--dark); margin-top: 10px; }

        .hint {
            margin: 12px 0 0;
            font-size: 13px;
            color: #44526b;
        }

        .order-form {
            margin-top: 14px;
            border-top: 1px solid var(--line);
            padding-top: 14px;
        }

        .order-form h4 {
            margin: 0 0 10px;
            font-size: 36px;
            line-height: 1;
        }

        input[type="text"],
        select,
        input[type="number"] {
            width: 100%;
            border: 1px solid #adbacd;
            border-radius: 14px;
            padding: 14px 14px;
            margin-bottom: 10px;
            background: #f7f7f7;
            font-size: 16px;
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
            .order-form h4 { font-size: 28px; }
            .status-form button,
            .order-form button { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <h1>View Tables & Take Orders</h1>
                <p class="subtitle">Update table status and add order items.</p>
            </div>
            <a class="nav-link" href="{{ route('employee.dashboard') }}">Back to Dashboard</a>
        </div>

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

        <div class="grid">
            @forelse($tables as $table)
                <div class="card">
                    <div class="head">
                        <h3 class="name">Table {{ $table->table_number }}</h3>
                        <span class="badge {{ in_array($table->status, ['available', 'reserved', 'occupied'], true) ? $table->status : 'available' }}">
                            {{ $table->status }}
                        </span>
                    </div>

                    <form class="status-form" method="POST" action="{{ route('employee.tables.status', $table->id) }}">
                        @csrf
                        <button
                            type="submit"
                            class="{{ $table->status === 'occupied' ? 'btn-release' : 'btn-occupy' }}"
                        >
                            {{ $table->status === 'occupied' ? 'Mark Unoccupied' : 'Mark Occupied' }}
                        </button>
                    </form>

                        @if($table->status === 'occupied')
                        <form class="order-form" method="POST" action="{{ route('employee.tables.addItem', $table->id) }}">
                            @csrf
                            <h4>Add Order Item</h4>
                            <select name="menu_item_id" required>
                                <option value="">Select menu item</option>
                                @foreach($menuItems as $menuItem)
                                    <option
                                        value="{{ $menuItem->id }}"
                                        {{ old('menu_item_id') == $menuItem->id ? 'selected' : '' }}
                                        {{ $menuItem->stock_quantity < 1 ? 'disabled' : '' }}
                                    >
                                        {{ $menuItem->name }} - Rs. {{ number_format((float) $menuItem->price, 0) }}{{ $menuItem->stock_quantity < 1 ? ' (Out of stock)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="quantity" min="1" placeholder="Quantity" required>
                            <button class="btn-order" type="submit">Add Item</button>
                        </form>

                        @if($table->orderItems->count())
                            <ul class="orders">
                                @foreach($table->orderItems as $item)
                                    <li>{{ $item->item_name }} x {{ $item->quantity }} @ Rs. {{ number_format((float) ($item->price ?? 0), 0) }}</li>
                                @endforeach
                            </ul>

                            <!-- Order Tracking Panel -->
                            <div class="order-tracking-panel" style="margin-top: 15px; padding: 15px; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0;">
                                <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 16px; color: #1e293b;">Order Status</h3>
                                
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 10px;">
                                    <!-- Step 1: Preparing -->
                                    <div class="status-step" id="step-preparing-{{ $table->id }}" style="text-align: center; flex: 1; transition: all 0.3s;">
                                        <div id="icon-preparing-{{ $table->id }}" style="width: 30px; height: 30px; border-radius: 50%; background: #3b82f6; color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto 5px; font-weight: bold; font-size: 14px; box-shadow: 0 0 0 3px #eff6ff; transition: all 0.3s;">1</div>
                                        <p style="margin: 0; font-size: 12px; font-weight: 600; color: #1e293b;">Preparing</p>
                                    </div>
                                    
                                    <!-- Line 1 -->
                                    <div style="flex: 1; height: 3px; background: #e2e8f0; margin: 0 5px; position: relative; top: -10px; border-radius: 2px;">
                                         <div id="line-1-{{ $table->id }}" style="width: 0%; height: 100%; background: #3b82f6; transition: width 1s ease-in-out; border-radius: 2px;"></div>
                                    </div>
                                    
                                    <!-- Step 2: In Process -->
                                    <div class="status-step" id="step-process-{{ $table->id }}" style="text-align: center; flex: 1; opacity: 0.5; transition: all 0.3s;">
                                        <div id="icon-process-{{ $table->id }}" style="width: 30px; height: 30px; border-radius: 50%; background: #94a3b8; color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto 5px; font-weight: bold; font-size: 14px; transition: all 0.3s;">2</div>
                                        <p style="margin: 0; font-size: 12px; font-weight: 600; color: #1e293b;">In Process</p>
                                    </div>
                                    
                                    <!-- Line 2 -->
                                    <div style="flex: 1; height: 3px; background: #e2e8f0; margin: 0 5px; position: relative; top: -10px; border-radius: 2px;">
                                        <div id="line-2-{{ $table->id }}" style="width: 0%; height: 100%; background: #10b981; transition: width 1s ease-in-out; border-radius: 2px;"></div>
                                    </div>
                                    
                                    <!-- Step 3: Ready -->
                                    <div class="status-step" id="step-ready-{{ $table->id }}" style="text-align: center; flex: 1; opacity: 0.5; transition: all 0.3s;">
                                        <div id="icon-ready-{{ $table->id }}" style="width: 30px; height: 30px; border-radius: 50%; background: #94a3b8; color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto 5px; font-weight: bold; font-size: 14px; transition: all 0.3s;">3</div>
                                        <p style="margin: 0; font-size: 12px; font-weight: 600; color: #1e293b;">Ready</p>
                                    </div>
                                </div>
                                
                                <div style="text-align: center; margin-top: 15px; padding-top: 10px; border-top: 1px solid #f1f5f9;">
                                    <p style="margin: 0; font-size: 13px; color: #64748b;">Status: <span id="current-status-text-{{ $table->id }}" style="font-weight: 700; color: #3b82f6; padding: 2px 8px; background: #eff6ff; border-radius: 12px; display: inline-block; margin-left: 5px;">Preparing</span></p>
                                </div>
                            </div>
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    setTimeout(() => {
                                        let line1 = document.getElementById('line-1-{{ $table->id }}');
                                        if(line1) line1.style.width = '100%';
                                        
                                        setTimeout(() => {
                                            let stepProcess = document.getElementById('step-process-{{ $table->id }}');
                                            if(stepProcess) stepProcess.style.opacity = '1';
                                            
                                            let iconProcess = document.getElementById('icon-process-{{ $table->id }}');
                                            if(iconProcess) {
                                                iconProcess.style.background = '#3b82f6';
                                                iconProcess.style.boxShadow = '0 0 0 3px #eff6ff';
                                            }
                                            
                                            let statusText = document.getElementById('current-status-text-{{ $table->id }}');
                                            if(statusText) statusText.innerText = 'In Process';
                                            
                                            setTimeout(() => {
                                                let line2 = document.getElementById('line-2-{{ $table->id }}');
                                                if(line2) line2.style.width = '100%';
                                                
                                                if(iconProcess) {
                                                    iconProcess.style.background = '#10b981';
                                                    iconProcess.style.boxShadow = '0 0 0 3px #ecfdf5';
                                                }
                                                if(line1) line1.style.background = '#10b981';
                                                
                                                let iconPreparing = document.getElementById('icon-preparing-{{ $table->id }}');
                                                if(iconPreparing) {
                                                    iconPreparing.style.background = '#10b981';
                                                    iconPreparing.style.boxShadow = '0 0 0 3px #ecfdf5';
                                                }
                                                
                                                let stepReady = document.getElementById('step-ready-{{ $table->id }}');
                                                if(stepReady) stepReady.style.opacity = '1';
                                                
                                                let iconReady = document.getElementById('icon-ready-{{ $table->id }}');
                                                if(iconReady) {
                                                    iconReady.style.background = '#10b981';
                                                    iconReady.style.boxShadow = '0 0 0 3px #ecfdf5';
                                                }
                                                
                                                if(statusText) {
                                                    statusText.innerText = 'Ready to Serve';
                                                    statusText.style.color = '#10b981';
                                                    statusText.style.background = '#ecfdf5';
                                                }
                                            }, 5000); 
                                        }, 1000);
                                    }, 5000);
                                });
                            </script>

                            <a class="nav-link" style="display:block; text-align:center; margin-top:10px; background:#1e3a8a;"
                               href="{{ route('employee.tables.invoice', $table->id) }}">
                                Generate Invoice
                            </a>
                        @endif
                    @else
                        <p class="hint">Set this {{ $table->status === 'reserved' ? 'reserved' : 'available' }} table to occupied before adding order items.</p>
                    @endif
                </div>
            @empty
                <p>No tables found. Ask admin to create tables first.</p>
            @endforelse
        </div>
    </div>
</body>
</html>
