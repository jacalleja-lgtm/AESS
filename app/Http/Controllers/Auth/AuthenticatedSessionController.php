<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authenticate the credentials
        $request->authenticate();

        // Regenerate session
        $request->session()->regenerate();

        $user = Auth::user();

        // Only allow admin, HR, evaluator, or approved employees
        if (!in_array($user->role, ['admin', 'hr', 'evaluator', 'employee'])) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'You are not authorized to access this system.',
            ]);
        }

        // Block unapproved employees
        if ($user->role === 'employee' && !$user->approved) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Your account is not approved yet. Please wait for admin approval.',
            ]);
        }

        // Redirect based on role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard'); // Admin dashboard
        }

        return redirect()->intended(route('dashboard')); // Employee dashboard
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
