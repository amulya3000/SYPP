<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Table;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\StockAlert;

class EmployeeTableController extends Controller
{
    public function viewOnly()
    {
        $tables = Table::with('orderItems')->get();
        return view('employee.tables.view', compact('tables'));
    }

    public function index()
    {
        $tables = Table::with('orderItems')->get();
        $menuItems = MenuItem::where('is_active', true)->orderBy('name')->get();

        return view('employee.tables.index', compact('tables', 'menuItems'));
    }

    public function updateStatus($id)
    {
        $table = Table::findOrFail($id);
        $wasReserved = $table->status === 'reserved';

        if (in_array($table->status, ['available', 'reserved'], true)) {
            $table->status = 'occupied';
            if (! $wasReserved) {
                $table->reserved_by_user_id = null;
            }
        } else {
            $table->status = 'available';
            $table->reserved_by_user_id = null;

            // Auto delete order items when table becomes unoccupied
            $table->orderItems()->delete();
        }

        $table->save();

        return back()->with('success', 'Table status updated');
    }

    public function addItem(Request $request, $id)
    {
        $request->validate([
            'menu_item_id' => 'required|integer|exists:menu_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $table = Table::findOrFail($id);

        if ($table->status != 'occupied') {
            return back()->with('error', 'Mark table occupied before adding items');
        }

        $quantity = (int) $request->quantity;
        $error = null;
        $employeeId = $request->user()->id ?? null;

        DB::transaction(function () use ($table, $request, $quantity, $employeeId, &$error) {
            $menuItem = MenuItem::where('is_active', true)
                ->whereKey($request->menu_item_id)
                ->lockForUpdate()
                ->first();

            if (! $menuItem) {
                $error = 'Selected menu item is not available.';
                return;
            }

            if ($menuItem->stock_quantity < $quantity) {
                $error = 'Not enough stock for '.$menuItem->name.'.';

                StockAlert::create([
                    'menu_item_id' => $menuItem->id,
                    'created_by_user_id' => $employeeId,
                    'requested_quantity' => $quantity,
                    'available_quantity' => (int) $menuItem->stock_quantity,
                    'message' => 'Order blocked: requested '.$quantity.' for '.$menuItem->name.', but only '.$menuItem->stock_quantity.' in stock.',
                ]);

                return;
            }

            OrderItem::create([
                'table_id' => $table->id,
                'menu_item_id' => $menuItem->id,
                'item_name' => $menuItem->name,
                'quantity' => $quantity,
                'price' => (int) round((float) $menuItem->price),
            ]);

            $menuItem->decrement('stock_quantity', $quantity);
        });

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Order item added');
    }

    public function invoice(int $id)
    {
        $table = Table::with('orderItems')->findOrFail($id);

        if ($table->orderItems->isEmpty()) {
            return back()->with('error', 'No order items found to generate invoice.');
        }

        $invoice = $this->buildInvoiceData($table);

        return view('employee.tables.invoice', compact('table', 'invoice'));
    }

    public function downloadInvoiceTxt(int $id)
    {
        $table = Table::with('orderItems')->findOrFail($id);

        if ($table->orderItems->isEmpty()) {
            return back()->with('error', 'No order items found to download invoice.');
        }

        $invoice = $this->buildInvoiceData($table);
        $filename = 'invoice-table-'.$table->table_number.'-'.$invoice['invoice_no'].'.txt';

        $lines = [
            'MITHO KHANA RESTAURANT',
            '------------------------------------------',
            'Invoice No: '.$invoice['invoice_no'],
            'Date: '.$invoice['generated_at'],
            'Table: '.$table->table_number,
            '------------------------------------------',
            'Items:',
        ];

        foreach ($invoice['items'] as $item) {
            $lines[] = sprintf(
                '- %s x %d @ Rs. %d = Rs. %d',
                $item['name'],
                $item['quantity'],
                $item['unit_price'],
                $item['line_total']
            );
        }

        $lines[] = '------------------------------------------';
        $lines[] = 'Subtotal: Rs. '.number_format($invoice['subtotal'], 0);
        $lines[] = 'Service Charge (2%): Rs. '.number_format($invoice['service_charge'], 0);
        $lines[] = 'Taxable Amount: Rs. '.number_format($invoice['taxable_amount'], 0);
        $lines[] = 'VAT (13%): Rs. '.number_format($invoice['vat'], 0);
        $lines[] = 'Grand Total: Rs. '.number_format($invoice['grand_total'], 0);
        $lines[] = '------------------------------------------';
        $lines[] = 'Thank you for dining with us.';

        $content = implode(PHP_EOL, $lines).PHP_EOL;

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    private function buildInvoiceData(Table $table): array
    {
        $items = $table->orderItems->map(function ($item) {
            $unitPrice = (int) round((float) ($item->price ?? 0));
            $lineTotal = (int) $item->quantity * $unitPrice;

            return [
                'name' => $item->item_name,
                'quantity' => (int) $item->quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        })->values()->all();

        $subtotal = (int) array_sum(array_column($items, 'line_total'));
        $serviceCharge = (int) round($subtotal * 0.02);
        $taxableAmount = $subtotal + $serviceCharge;
        $vat = (int) round($taxableAmount * 0.13);
        $grandTotal = $taxableAmount + $vat;

        return [
            'invoice_no' => 'INV-T'.$table->table_number.'-'.now()->format('YmdHis'),
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'items' => $items,
            'subtotal' => $subtotal,
            'service_charge' => $serviceCharge,
            'taxable_amount' => $taxableAmount,
            'vat' => $vat,
            'grand_total' => $grandTotal,
        ];
    }
}
