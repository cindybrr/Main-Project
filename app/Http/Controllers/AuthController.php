<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect berdasarkan role
            return match ($user->role) {
                'staff' => redirect()->route('staff.dashboard')
                    ->with('success', 'Selamat datang, ' . $user->name),
                    
                'finance' => redirect()->route('finance.dashboard')
                    ->with('success', 'Selamat datang, ' . $user->name),
                    
                'manager' => redirect()->route('manager.dashboard')
                    ->with('success', 'Selamat datang, ' . $user->name),
                    
                'admin' => redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang, ' . $user->name),
                    
                default => redirect()->route('login')
                    ->with('error', 'Role tidak dikenali')
            };
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout');
    }
}