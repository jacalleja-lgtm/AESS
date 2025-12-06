<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Applicant;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ------------------------------
        // USER STATISTICS
        // ------------------------------
        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $hrCount = User::where('role', 'hr')->count();

        // ------------------------------
        // PENDING EMPLOYEES
        // ------------------------------
        // Assuming 'status' column exists
        $pendingEmployees = User::where('status', 'pending')->get();

        // ------------------------------
        // ALL USERS
        // ------------------------------
        $users = User::all();

        // ------------------------------
        // TOP APPLICANTS
        // ------------------------------
        // Fetch top 5 applicants by total_score
        $topApplicants = Applicant::whereNotNull('total_score')
                                  ->orderByDesc('total_score')
                                  ->take(5)
                                  ->get();

        // ------------------------------
        // RETURN VIEW
        // ------------------------------
        return view('admin.dashboard', compact(
            'totalUsers',
            'adminCount',
            'hrCount',
            'pendingEmployees',
            'users',
            'topApplicants'
        ));
    }
}
