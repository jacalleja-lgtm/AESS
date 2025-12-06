<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login'); // separate admin login view
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ]);

        if(Auth::attempt($credentials)){
            $user = Auth::user();
            if($user->role !== 'admin'){
                Auth::logout();
                return back()->withErrors(['email'=>'Not authorized as admin']);
            }
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }
}
