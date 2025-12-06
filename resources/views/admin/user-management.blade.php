<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'adminCount' => User::where('role', 'admin')->count(),
            'hrCount' => User::where('role', 'hr')->count(),
            'users' => User::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:admin,evaluator,hr',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make('password123'), // default password
        ]);

        return back()->with('success', 'User added successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User removed successfully.');
    }

    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,evaluator,hr',
        ]);

        $user->update([
            'role' => $request->role,
        ]);

        return back()->with('success', 'Role assigned successfully.');
    }
}
