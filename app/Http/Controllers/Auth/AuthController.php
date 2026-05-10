<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ─── SHOW LOGIN FORM ─────────────────────────────────────
    public function showLogin()
    {
        if (Auth::guard('employee')->check()) {
            return redirect()->route('home');
        }
        return view('Login');
    }

    // ─── HANDLE LOGIN ─────────────────────────────────────────
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

      if (Auth::guard('employee')->attempt($credentials, $remember)) {
    $request->session()->regenerate();
    $user = Auth::guard('employee')->user();

    $redirect = $user->type === 'admin'
        ? redirect()->route('showdashboard')
        : redirect()->route('home');

    return $redirect->with('success', 'Welcome back, ' . $user->name . '!');
}

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'These credentials do not match our records.',
            ]);
    }

    // ─── SHOW REGISTER FORM ──────────────────────────────────
    public function showRegister()
    {
        if (Auth::guard('employee')->check()) {
            return redirect()->route('home');
        }
        return view('Register');
    }

    // ─── HANDLE REGISTER ──────────────────────────────────────
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:employees,email'],
            'type'     => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $employee = Employee::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'type'     => $validated['type'] ?? 'employee',
            'password' => Hash::make($validated['password']),
        ]);
  $redirect = $employee->type === 'admin'
        ? redirect()->route('showdashboard')
        : redirect()->route('home');
        Auth::guard('employee')->login($employee);

           return $redirect->with('success', 'Welcome, ' . $employee->name . '!');

    }

    // ─── LOGOUT ───────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::guard('employee')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'You have been signed out successfully.');
    }
}
