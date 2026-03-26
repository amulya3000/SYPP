<?php

namespace App\Http\Controllers;

use App\Models\ReservationRequest;
use App\Models\Table;
use Illuminate\Http\Request;

class CustomerTableController extends Controller
{
    public function index()
    {
        $tables = Table::with('reservedBy:id,name')->orderBy('table_number')->get();

        return view('customer.tables.index', compact('tables'));
    }

    public function reserve(int $id, Request $request)
    {
        $table = Table::findOrFail($id);

        if ($table->status !== 'available') {
            return back()->with('error', 'This table is not available for reservation.');
        }

        $pendingExists = ReservationRequest::where('table_id', $table->id)
            ->where('status', 'pending')
            ->exists();

        if ($pendingExists) {
            return back()->with('error', 'Reservation request is already pending for this table.');
        }

        ReservationRequest::create([
            'table_id' => $table->id,
            'customer_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Reservation request sent to admin for approval.');
    }
}
