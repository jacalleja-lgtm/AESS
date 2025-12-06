<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApplicantApprovalController extends Controller
{
    /**
     * APPROVE APPLICANT
     */
    public function approve(Request $request)
    {
        $applicant = Applicant::find($request->id);

        if (!$applicant) {
            return response()->json(['error' => 'Applicant not found.'], 404);
        }

        if ($applicant->status !== 'pending') {
            return response()->json(['error' => 'This applicant has already been processed.'], 400);
        }

        // -------------------------------------
        // CREATE USER FROM APPLICANT
        // -------------------------------------
        $user = User::create([
            'name'     => $applicant->name,
            'email'    => $applicant->email,
            'password' => Hash::make('password123'), // or generate random
            'role'     => 'employee',
            'status'   => 'active',
        ]);

        // -------------------------------------
        // UPDATE APPLICANT STATUS
        // -------------------------------------
        $applicant->status = 'approved';
        $applicant->save();

        return response()->json([
            'success' => true,
            'message' => 'Applicant approved successfully.',
            'user_id' => $user->id
        ]);
    }

    /**
     * REJECT APPLICANT
     */
    public function reject(Request $request)
    {
        $applicant = Applicant::find($request->id);

        if (!$applicant) {
            return response()->json(['error' => 'Applicant not found.'], 404);
        }

        if ($applicant->status !== 'pending') {
            return response()->json(['error' => 'This applicant has already been processed.'], 400);
        }

        // -------------------------------------
        // UPDATE APPLICANT STATUS
        // -------------------------------------
        $applicant->status = 'rejected';
        $applicant->save();

        return response()->json([
            'success' => true,
            'message' => 'Applicant rejected successfully.'
        ]);
    }
}
