<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Show Admin Login Form
     */
    public function showLoginForm()
    {
        return view('admin.auth.login'); // matches resources/views/admin/auth/login.blade.php
    }

    /**
     * Handle Admin Login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Ensure the user exists and has the admin role
        $admin = \App\Models\Admin::where('email', $request->email)->first();
        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors([
                'email' => 'Invalid credentials or you are not an admin.',
            ]);
        }

        // Log in the admin using the correct guard
        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    /**
     * Admin Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        $users = User::all();
        $totalUsers = $users->count();
        $adminCount = $users->where('role', 'admin')->count();
        $hrCount = $users->where('role', 'hr')->count();

        $pendingApplicants = Applicant::where('status', 'pending')->get();

        return view('admin.dashboard', compact(
            'users',
            'totalUsers',
            'adminCount',
            'hrCount',
            'pendingApplicants'
        ));
    }

    // Admin Profile
    public function profile()
    {
        $admin = Auth::user();
        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
        ]);

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        return redirect()->back()->with('success', 'Password updated successfully.');
    }

    // Users Management
    public function addUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:evaluator,admin,hr,employee',
            'password' => 'required|string|min:8|confirmed', // Ensure password confirmation
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password),
            'approved' => $request->role === 'employee' ? false : true,
        ]);

        // Ensure the user can log in by default
        $user->save();

        return response()->json([
            'message' => 'User added successfully.',
            'user' => $user
        ]);
    }

    public function removeUser(Request $request, $id)
    {
        if ($request->isMethod('delete')) {
            $user = User::find($id);
            if (!$user) return response()->json(['message' => 'User not found.'], 404);
            if (Auth::id() === $user->id) return response()->json(['message' => 'You cannot delete your own account.'], 403);

            $user->delete();
            return response()->json(['message' => 'User removed successfully.']);
        }

        return response()->json(['message' => 'Invalid request method.'], 405);
    }

    public function assignRole(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'User not found.'], 404);

        $request->validate([
            'role' => 'required|in:evaluator,admin,hr,employee',
        ]);

        if (Auth::id() === $user->id) return response()->json(['message' => 'You cannot change your own role.'], 403);

        $user->role = $request->role;
        $user->save();

        return response()->json(['message' => 'Role assigned successfully.', 'role' => $user->role]);
    }

    // Applicants
    public function approveApplicant($id)
    {
        $applicant = Applicant::find($id);
        if (!$applicant) return response()->json(['message' => 'Applicant not found.'], 404);

        $applicant->status = 'approved';
        $applicant->save();

        return response()->json(['message' => 'Applicant approved successfully.']);
    }

    public function rejectApplicant($id)
    {
        $applicant = Applicant::find($id);
        if (!$applicant) return response()->json(['message' => 'Applicant not found.'], 404);

        $applicant->status = 'rejected';
        $applicant->save();

        return response()->json(['message' => 'Applicant rejected successfully.']);
    }
}
