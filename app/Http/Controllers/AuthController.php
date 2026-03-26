<?php

namespace App\Http\Controllers;

use App\Models\ReservationRequest;
use App\Models\Table;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        $tableId = request()->integer('table');
        $selectedTable = null;

        if ($tableId > 0) {
            $selectedTable = Table::query()
                ->where('status', 'available')
                ->whereDoesntHave('reservationRequests', function ($query) {
                    $query->where('status', 'pending');
                })
                ->find($tableId);
        }

        return view('auth.register', compact('selectedTable'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'in:customer,employee'],
            'table_id' => ['nullable', 'integer', 'exists:tables,id'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_approved' => false,
        ]);

        $hasReservationRequest = false;
        if ($user->role === 'customer' && ! empty($data['table_id'])) {
            $hasReservationRequest = $this->createSignupReservationRequest((int) $data['table_id'], $user->id);
        }

        $message = $hasReservationRequest
            ? 'Registration submitted. Table reservation request also sent to admin for approval.'
            : 'Registration submitted. Wait for admin approval before login.';

        return redirect()->route('login')->with('error', $message);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role !== 'admin' && ! $user->is_approved) {
                Auth::logout();
                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Your account is pending admin approval.');
            }

            return $this->redirectByRole($user->role);
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

    private function redirectByRole(string $role)
    {
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'employee') {
            return redirect()->route('employee.dashboard');
        }

        if ($role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        Auth::logout();
        return redirect()->route('login')->with('error', 'Unknown role');
    }

    private function createSignupReservationRequest(int $tableId, int $customerId): bool
    {
        $table = Table::find($tableId);
        if (! $table || $table->status !== 'available') {
            return false;
        }

        $pendingExists = ReservationRequest::where('table_id', $tableId)
            ->where('status', 'pending')
            ->exists();

        if ($pendingExists) {
            return false;
        }

        ReservationRequest::create([
            'table_id' => $tableId,
            'customer_id' => $customerId,
            'status' => 'pending',
        ]);

        return true;
    }
}
