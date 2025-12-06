<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    // ---------------------------------------
    // Redirect to dashboard
    // ---------------------------------------
    public function dashboard()
    {
        return app(AdminDashboardController::class)->index();
    }

    // ---------------------------------------
    // List all users
    // ---------------------------------------
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users.index', compact('users'));
    }

    // ---------------------------------------
    // Add user
    // ---------------------------------------
    public function addUser(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required','email','max:255', Rule::unique('users','email')],
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,hr,evaluator,employee',
        ]);

        $password = $data['password'] ?? 'ChangeMe123!';

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($password),
            'role'     => $data['role'],
        ]);

        return $request->expectsJson()
            ? response()->json(['message' => "User added. Default password: $password"])
            : redirect()->back()->with('success', "User added. Default password: $password");
    }

    // ---------------------------------------
    // Remove user
    // ---------------------------------------
    public function removeUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            $message = "You cannot remove yourself.";
            return $request->expectsJson()
                ? response()->json(['message'=>$message], 403)
                : redirect()->back()->with('error', $message);
        }

        $user->delete();

        return $request->expectsJson()
            ? response()->json(['message'=>"User removed successfully."])
            : redirect()->back()->with('success',"User removed.");
    }

    // ---------------------------------------
    // Assign role
    // ---------------------------------------
    public function assignRole(Request $request, $id)
    {
        $data = $request->validate([
            'role' => 'required|in:admin,hr,evaluator,employee'
        ]);

        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            $message = "You cannot change your own role.";
            return $request->expectsJson()
                ? response()->json(['message'=>$message], 403)
                : redirect()->back()->with('error', $message);
        }

        $user->role = $data['role'];
        $user->save();

        return $request->expectsJson()
            ? response()->json(['message'=>"Role assigned to {$user->name}."])
            : redirect()->back()->with('success', "Role assigned to {$user->name}.");
    }

    // ---------------------------------------
    // Approve Pending User
    // ---------------------------------------
    public function approveUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->role !== null) {
            $message = "User already approved.";
            return $request->expectsJson()
                ? response()->json(['message'=>$message], 403)
                : redirect()->back()->with('error', $message);
        }

        $user->role = 'employee';
        $user->save();

        return $request->expectsJson()
            ? response()->json(['message'=>"User {$user->name} approved."])
            : redirect()->back()->with('success',"User {$user->name} approved.");
    }

    // ---------------------------------------
    // Reject Pending User
    // ---------------------------------------
    public function rejectUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->role !== null) {
            return $request->expectsJson()
                ? response()->json(['message' => "User is already approved and cannot be rejected."], 403)
                : redirect()->back()->with('error', "User is already approved and cannot be rejected.");
        }

        $user->delete();

        return $request->expectsJson()
            ? response()->json(['message'=>"User {$user->name} rejected and removed."])
            : redirect()->back()->with('success', "User {$user->name} rejected and removed.");
    }

    // ---------------------------------------
    // Approve Pending Applicant
    // ---------------------------------------
    public function approveApplicant(Request $request, $id)
    {
        $applicant = Applicant::findOrFail($id);
        $applicant->status = 'approved';
        $applicant->save();

        return $request->expectsJson()
            ? response()->json(['message'=>"Applicant {$applicant->full_name} approved."])
            : redirect()->back()->with('success',"Applicant {$applicant->full_name} approved.");
    }

    // ---------------------------------------
    // Reject Pending Applicant
    // ---------------------------------------
    public function rejectApplicant(Request $request, $id)
    {
        $applicant = Applicant::findOrFail($id);
        $applicant->status = 'rejected';
        $applicant->save();

        return $request->expectsJson()
            ? response()->json(['message'=>"Applicant {$applicant->full_name} rejected."])
            : redirect()->back()->with('success',"Applicant {$applicant->full_name} rejected.");
    }

    // ---------------------------------------
    // Reset user password
    // ---------------------------------------
    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $temp = 'TempPass123!';
        $user->password = Hash::make($temp);
        $user->save();

        return $request->expectsJson()
            ? response()->json(['message'=>"Password reset for {$user->name}. Temporary password: $temp"])
            : redirect()->back()->with('success',"Password reset for {$user->name}. Temporary password: $temp");
    }
}
