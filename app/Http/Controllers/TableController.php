<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Table;
use App\Models\User;
use App\Models\ReservationRequest;
use App\Notifications\TableCreatedNotification;
use Illuminate\Support\Facades\Notification;

class TableController extends Controller
{
    // View all tables
    public function index()
    {
        $tables = Table::with('reservedBy:id,name,email')
            ->latest()
            ->get();

        $customers = User::where('role', 'customer')
            ->where('is_approved', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.tables.index', compact('tables', 'customers'));
    }

    // Store new table
    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:50|unique:tables,table_number'
        ]);

        $table = Table::create([
            'table_number' => $request->table_number,
            // Keep role aligned with employee-facing table workflow.
            'role' => 'employee',
            'status' => 'available',
        ]);

        User::where('role', 'employee')
            ->get()
            ->each
            ->notify(new TableCreatedNotification($table));

        try {
            Notification::route('mail', 'amulyapushpa143@gmail.com')
                ->notify(new TableCreatedNotification($table));
            $mailMessage = '';
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('SMTP Error: ' . $e->getMessage());
            $mailMessage = ' (Warning: Email notification failed, check .env credentials)';
        }

        return redirect()->back()->with('success', 'Table Created' . $mailMessage);
    }

    // Delete table
    public function destroy($id)
    {
        Table::findOrFail($id)->delete();
        return back()->with('success', 'Table Deleted');
    }

    public function updateStatus(Request $request, int $id)
    {
        $table = Table::with('reservedBy')->findOrFail($id);
        $wasReserved = $table->status === 'reserved';

        $data = $request->validate([
            'status' => ['required', Rule::in(['available', 'reserved', 'occupied'])],
            'reserved_by_user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'customer')->where('is_approved', true);
                }),
            ],
        ]);

        $status = $data['status'];
        $reservedByUserId = $data['reserved_by_user_id'] ?? null;

        if ($status === 'reserved' && ! $reservedByUserId) {
            return back()->with('error', 'Select a customer to reserve this table.');
        }

        DB::transaction(function () use ($table, $status, $reservedByUserId, $wasReserved) {
            if ($status === 'available') {
                $table->status = 'available';
                $table->reserved_by_user_id = null;
                $table->save();

                ReservationRequest::where('table_id', $table->id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->update(['status' => 'cancelled']);
                return;
            }

            if ($status === 'reserved') {
                $table->status = 'reserved';
                $table->reserved_by_user_id = $reservedByUserId;
                $table->save();

                ReservationRequest::where('table_id', $table->id)
                    ->where('status', 'pending')
                    ->where('customer_id', '!=', $reservedByUserId)
                    ->update(['status' => 'rejected']);

                ReservationRequest::updateOrCreate(
                    [
                        'table_id' => $table->id,
                        'customer_id' => $reservedByUserId,
                    ],
                    ['status' => 'approved']
                );
                return;
            }

            $table->status = 'occupied';
            if (! $wasReserved) {
                $table->reserved_by_user_id = null;
            }
            $table->save();

            ReservationRequest::where('table_id', $table->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        });

        return back()->with('success', 'Table updated successfully.');
    }

    public function cancelReservation(int $id)
    {
        $table = Table::findOrFail($id);

        DB::transaction(function () use ($table) {
            $currentReservedBy = $table->reserved_by_user_id;

            $table->status = 'available';
            $table->reserved_by_user_id = null;
            $table->save();

            ReservationRequest::where('table_id', $table->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);

            if ($currentReservedBy) {
                ReservationRequest::where('table_id', $table->id)
                    ->where('customer_id', $currentReservedBy)
                    ->where('status', 'approved')
                    ->update(['status' => 'cancelled']);
            }
        });

        return back()->with('success', 'Reservation cancelled and table opened as available.');
    }
}
