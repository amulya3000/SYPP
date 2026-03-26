<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Table {{ $table->table_number }}</title>
    <style>
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background: #f6f6f2;
            color: #1f2937;
            padding: 24px 14px;
        }
        .shell {
            max-width: 820px;
            margin: 0 auto;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .btn {
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
        }
        .btn-back { background: #0f766e; }
        .btn-download { background: #1d4ed8; }
        .invoice {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }
        .head {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            border-bottom: 2px solid #111827;
            padding-bottom: 14px;
            margin-bottom: 14px;
        }
        .brand h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 0.6px;
        }
        .brand p {
            margin: 3px 0 0;
            font-size: 13px;
            color: #4b5563;
        }
        .meta {
            text-align: right;
            font-size: 13px;
            color: #374151;
        }
        .meta p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border-bottom: 1px solid #d1d5db;
            padding: 10px 8px;
            font-size: 14px;
        }
        th {
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.4px;
            text-align: left;
            background: #f8fafc;
        }
        .num {
            text-align: right;
            white-space: nowrap;
        }
        .summary {
            margin-top: 16px;
            margin-left: auto;
            width: 320px;
            max-width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 10px 12px;
            background: #fcfcfc;
        }
        .row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 0;
            font-size: 14px;
        }
        .total {
            border-top: 2px solid #111827;
            margin-top: 6px;
            padding-top: 8px;
            font-size: 16px;
            font-weight: 800;
        }
    </style>
</head>
<body>
    <div class="shell">
        <div class="actions">
            <a class="btn btn-back" href="{{ route('employee.tables.index') }}">Back to Take Orders</a>
            <a class="btn btn-download" href="{{ route('employee.tables.invoice.download', $table->id) }}">Download Invoice TXT</a>
        </div>

        <section class="invoice">
            <div class="head">
                <div class="brand">
                    <h1>Mitho Khana Restaurant</h1>
                    <p>Fine Dining & Family Service</p>
                </div>
                <div class="meta">
                    <p><b>Invoice No:</b> {{ $invoice['invoice_no'] }}</p>
                    <p><b>Date:</b> {{ $invoice['generated_at'] }}</p>
                    <p><b>Table:</b> {{ $table->table_number }}</p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Item</th>
                        <th class="num">Qty</th>
                        <th class="num">Unit Price</th>
                        <th class="num">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice['items'] as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td class="num">{{ $item['quantity'] }}</td>
                            <td class="num">Rs. {{ number_format($item['unit_price'], 0) }}</td>
                            <td class="num">Rs. {{ number_format($item['line_total'], 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="summary">
                <div class="row"><span>Subtotal</span><span>Rs. {{ number_format($invoice['subtotal'], 0) }}</span></div>
                <div class="row"><span>Service Charge (2%)</span><span>Rs. {{ number_format($invoice['service_charge'], 0) }}</span></div>
                <div class="row"><span>Taxable Amount</span><span>Rs. {{ number_format($invoice['taxable_amount'], 0) }}</span></div>
                <div class="row"><span>VAT (13%)</span><span>Rs. {{ number_format($invoice['vat'], 0) }}</span></div>
                <div class="row total"><span>Grand Total</span><span>Rs. {{ number_format($invoice['grand_total'], 0) }}</span></div>
            </div>
        </section>
    </div>
</body>
</html>
