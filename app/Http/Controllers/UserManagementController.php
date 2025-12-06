<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // Show list + search
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::when($search, function ($query) use ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        })
        ->orderBy('id', 'asc')
        ->get();

        return view('user-management.index', compact('users', 'search'));
    }

    // Add HR Employee
    public function store(Request $request)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'  => ['required', Rule::in(['admin', 'evaluator', 'hr'])],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => bcrypt('password123'), // Temporary
        ]);

        return back()->with('success', 'Employee added successfully.');
    }

    // Remove HR Employee
    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin users cannot be deleted.');
        }

        $user->delete();

        return back()->with('success', 'User removed.');
    }

    // Assign Role
    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', Rule::in(['admin', 'evaluator', 'hr'])],
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'Role updated.');
    }
}
