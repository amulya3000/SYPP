<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\ReservationRequest;
use App\Models\StockAlert;
use App\Models\Table;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalEmployees = User::where('role', 'employee')->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $pendingUsersCount = User::whereIn('role', ['employee', 'customer'])
            ->where('is_approved', false)
            ->count();

        $totalTables = Table::count();
        $occupiedTables = Table::where('status', 'occupied')->count();
        $availableTables = Table::where('status', 'available')->count();
        $reservedTables = Table::where('status', 'reserved')->count();

        $totalOrderItems = OrderItem::count();
        $todayOrderItems = OrderItem::whereDate('created_at', now()->toDateString())->count();

        $totalSales = (float) (OrderItem::query()
            ->selectRaw('COALESCE(SUM(quantity * price), 0) as total_sales')
            ->value('total_sales') ?? 0);

        $recentUsers = User::latest()->limit(6)->get(['name', 'email', 'role', 'created_at']);
        $pendingUsers = User::whereIn('role', ['employee', 'customer'])
            ->where('is_approved', false)
            ->latest()
            ->limit(10)
            ->get(['id', 'name', 'email', 'role', 'created_at']);

        $pendingReservationRequests = ReservationRequest::with(['table:id,table_number', 'customer:id,name,email'])
            ->where('status', 'pending')
            ->latest()
            ->limit(10)
            ->get();

        $recentOrders = OrderItem::with('table:id,table_number')
            ->latest()
            ->limit(8)
            ->get();

        $menuItems = MenuItem::orderBy('name')->get(['id', 'name', 'price', 'stock_quantity', 'is_active']);

        $stockAlerts = StockAlert::with(['menuItem:id,name', 'createdBy:id,name'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalEmployees',
            'totalCustomers',
            'pendingUsersCount',
            'totalTables',
            'occupiedTables',
            'availableTables',
            'reservedTables',
            'totalOrderItems',
            'todayOrderItems',
            'totalSales',
            'recentUsers',
            'pendingUsers',
            'pendingReservationRequests',
            'recentOrders',
            'menuItems',
            'stockAlerts'
        ));
    }

    public function approveUser(int $id)
    {
        $user = User::whereIn('role', ['employee', 'customer'])->findOrFail($id);
        $user->is_approved = true;
        $user->save();

        return back()->with('success', ucfirst($user->role).' approved successfully.');
    }

    public function approveReservationRequest(int $id)
    {
        $requestModel = ReservationRequest::with('table')->where('status', 'pending')->findOrFail($id);

        if (! $requestModel->table || $requestModel->table->status !== 'available') {
            $requestModel->status = 'rejected';
            $requestModel->save();

            return back()->with('error', 'Reservation request cannot be approved because table is not available.');
        }

        DB::transaction(function () use ($requestModel) {
            $table = $requestModel->table;
            $table->status = 'reserved';
            $table->reserved_by_user_id = $requestModel->customer_id;
            $table->save();

            $requestModel->status = 'approved';
            $requestModel->save();

            ReservationRequest::where('table_id', $table->id)
                ->where('status', 'pending')
                ->where('id', '!=', $requestModel->id)
                ->update(['status' => 'rejected']);
        });

        return back()->with('success', 'Reservation request approved and table marked as reserved.');
    }
}
