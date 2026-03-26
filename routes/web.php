<?php

use Illuminate\Support\Facades\Route;
use App\Models\ReservationRequest;
use App\Models\Table;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerTableController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\EmployeeTableController;

// Public website pages
Route::view('/', 'site.home')->name('home');

// New Features
Route::view('/quote', 'features.quote')->name('features.quote');
Route::view('/timer', 'features.timer')->name('features.timer');
Route::view('/calculator', 'features.calculator')->name('features.calculator');

// Frontend Pages
Route::view('/faq', 'frontend.faq')->name('faq');
Route::view('/pricing', 'frontend.pricing')->name('pricing');
Route::view('/team', 'frontend.team')->name('team');

Route::view('/about', 'site.about')->name('about');
Route::get('/services', function () {
    $tables = Table::with('reservedBy:id,name')->orderBy('table_number')->get();
    $pendingTableIds = ReservationRequest::where('status', 'pending')
        ->pluck('table_id')
        ->all();
    $myPendingTableIds = auth()->check() && auth()->user()->role === 'customer'
        ? ReservationRequest::where('status', 'pending')->where('customer_id', auth()->id())->pluck('table_id')->all()
        : [];

    return view('site.services', compact('tables', 'pendingTableIds', 'myPendingTableIds'));
})->name('services');
Route::view('/contact', 'site.contact')->name('contact');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Admin Dashboard (protected by admin middleware)
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Admin Tables CRUD
    Route::get('/admin/tables', [TableController::class, 'index'])
        ->name('admin.tables.index');

    Route::post('/admin/tables', [TableController::class, 'store'])
        ->name('admin.tables.store');

    Route::delete('/admin/tables/{id}', [TableController::class, 'destroy'])
        ->name('admin.tables.destroy');

    Route::post('/admin/tables/{id}/update-status', [TableController::class, 'updateStatus'])
        ->name('admin.tables.updateStatus');

    Route::post('/admin/tables/{id}/cancel-reservation', [TableController::class, 'cancelReservation'])
        ->name('admin.tables.cancelReservation');

    Route::post('/admin/users/{id}/approve', [AdminDashboardController::class, 'approveUser'])
        ->name('admin.users.approve');

    Route::post('/admin/reservation-requests/{id}/approve', [AdminDashboardController::class, 'approveReservationRequest'])
        ->name('admin.reservation_requests.approve');
});

// Customer Dashboard (protected by customer middleware)
Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])
        ->name('customer.dashboard');

    Route::post('/customer/reservation-requests/{id}/cancel', [CustomerDashboardController::class, 'cancelReservation'])
        ->name('customer.reservations.cancel');

    Route::post('/customer/feedback', [CustomerDashboardController::class, 'submitFeedback'])
        ->name('customer.feedback.submit');

    Route::get('/customer/tables/{id}/invoice', [CustomerDashboardController::class, 'invoice'])
        ->name('customer.tables.invoice');

    Route::get('/customer/tables/{id}/invoice/download', [CustomerDashboardController::class, 'downloadInvoiceTxt'])
        ->name('customer.tables.invoice.download');

    Route::get('/customer/tables', [CustomerTableController::class, 'index'])
        ->name('customer.tables.index');

    Route::post('/customer/tables/{id}/reserve', [CustomerTableController::class, 'reserve'])
        ->name('customer.tables.reserve');
});

// Employee Dashboard (protected by employee middleware)
Route::middleware(['auth', 'employee'])->group(function () {

    Route::get('/employee/dashboard', function () {
        $notifications = auth()
            ->user()
            ->unreadNotifications()
            ->latest()
            ->limit(8)
            ->get();

        return view('employee.dashboard', compact('notifications'));
    })->name('employee.dashboard');

    Route::post('/employee/notifications/{id}/remove', function ($id) {
        $notification = auth()
            ->user()
            ->notifications()
            ->findOrFail($id);

        $notification->delete();

        return back()->with('success', 'Notification removed');
    })->name('employee.notifications.remove');

    // Employee Tables
    Route::get('/employee/tables/view', [EmployeeTableController::class, 'viewOnly'])
        ->name('employee.tables.view');

    Route::get('/employee/tables', [EmployeeTableController::class, 'index'])
        ->name('employee.tables.index');

    Route::post('/employee/tables/{id}/status', [EmployeeTableController::class, 'updateStatus'])
        ->name('employee.tables.status');

    Route::post('/employee/tables/{id}/add-item', [EmployeeTableController::class, 'addItem'])
        ->name('employee.tables.addItem');

    Route::get('/employee/tables/{id}/invoice', [EmployeeTableController::class, 'invoice'])
        ->name('employee.tables.invoice');

    Route::get('/employee/tables/{id}/invoice/download', [EmployeeTableController::class, 'downloadInvoiceTxt'])
        ->name('employee.tables.invoice.download');
});
