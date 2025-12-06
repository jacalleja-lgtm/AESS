<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class AdminApplicantController extends Controller
{
    // ---------------------------------------
    // Approve Pending Applicant
    // ---------------------------------------
    public function approve(Request $request, $id)
    {
        $applicant = Applicant::findOrFail($id);

        if ($applicant->status !== 'pending') {
            return $request->expectsJson()
                ? response()->json(['message' => "Applicant is already {$applicant->status}."], 403)
                : redirect()->back()->with('error', "Applicant is already {$applicant->status}.");
        }

        $applicant->status = 'approved';
        $applicant->save();

        return $request->expectsJson()
            ? response()->json(['message' => "Applicant {$applicant->full_name} approved."])
            : redirect()->back()->with('success', "Applicant {$applicant->full_name} approved.");
    }

    // ---------------------------------------
    // Reject Pending Applicant
    // ---------------------------------------
    public function reject(Request $request, $id)
    {
        $applicant = Applicant::findOrFail($id);

        if ($applicant->status !== 'pending') {
            return $request->expectsJson()
                ? response()->json(['message' => "Applicant is already {$applicant->status}."], 403)
                : redirect()->back()->with('error', "Applicant is already {$applicant->status}.");
        }

        $applicant->status = 'rejected';
        $applicant->save();

        return $request->expectsJson()
            ? response()->json(['message' => "Applicant {$applicant->full_name} rejected."])
            : redirect()->back()->with('success', "Applicant {$applicant->full_name} rejected.");
    }
}
