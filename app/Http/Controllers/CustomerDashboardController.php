<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\ReservationRequest;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $tables = Table::with('orderItems')
            ->where('reserved_by_user_id', $request->user()->id)
            ->orderBy('table_number')
            ->get();

        $reservationRequests = ReservationRequest::with('table:id,table_number')
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->get();

        $feedbacks = Feedback::with('table:id,table_number')
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('customer.dashboard', compact('tables', 'reservationRequests', 'feedbacks'));
    }

    public function cancelReservation(int $id, Request $request)
    {
        $reservation = ReservationRequest::with('table')
            ->where('customer_id', $request->user()->id)
            ->findOrFail($id);

        if (! in_array($reservation->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'Only pending or approved reservations can be cancelled.');
        }

        if ($reservation->status === 'approved') {
            if (! $reservation->table) {
                $reservation->status = 'cancelled';
                $reservation->save();

                return back()->with('success', 'Reservation cancelled.');
            }

            if ((int) $reservation->table->reserved_by_user_id !== (int) $request->user()->id) {
                return back()->with('error', 'This reservation is not assigned to your account.');
            }

            if ($reservation->table->status !== 'reserved') {
                return back()->with('error', 'This table is already occupied or unavailable, cannot cancel now.');
            }
        }

        DB::transaction(function () use ($reservation) {
            if ($reservation->status === 'approved' && $reservation->table) {
                $table = $reservation->table;
                $table->status = 'available';
                $table->reserved_by_user_id = null;
                $table->save();
            }

            $reservation->status = 'cancelled';
            $reservation->save();
        });

        return back()->with('success', 'Reservation cancelled and table is available again.');
    }

    public function submitFeedback(Request $request)
    {
        $data = $request->validate([
            'table_id' => ['nullable', 'integer', 'exists:tables,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback_text' => ['required', 'string', 'max:1500'],
        ]);

        if (! empty($data['table_id'])) {
            $hasApprovedReservation = ReservationRequest::where('customer_id', $request->user()->id)
                ->where('table_id', $data['table_id'])
                ->where('status', 'approved')
                ->exists();

            if (! $hasApprovedReservation) {
                return back()->with('error', 'You can submit table feedback only for your approved reservations.');
            }
        }

        Feedback::create([
            'customer_id' => $request->user()->id,
            'table_id' => $data['table_id'] ?? null,
            'rating' => $data['rating'],
            'feedback_text' => trim($data['feedback_text']),
        ]);

        return back()->with('success', 'Thank you. Your feedback has been submitted.');
    }

    public function invoice(int $id, Request $request)
    {
        $table = Table::with('orderItems')
            ->where('reserved_by_user_id', $request->user()->id)
            ->findOrFail($id);

        if ($table->orderItems->isEmpty()) {
            return back()->with('error', 'No order items found to generate invoice.');
        }

        $invoice = $this->buildInvoiceData($table);

        return view('customer.invoice', compact('table', 'invoice'));
    }

    public function downloadInvoiceTxt(int $id, Request $request)
    {
        $table = Table::with('orderItems')
            ->where('reserved_by_user_id', $request->user()->id)
            ->findOrFail($id);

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
