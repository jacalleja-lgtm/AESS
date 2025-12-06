<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    /**
     * Show all applicants for evaluation (only approved applicants pending evaluation).
     */
    public function index()
    {
        // Only show applicants who are approved but not yet evaluated
        $applicants = Applicant::where('status', 'approved')
            ->whereDoesntHave('evaluation') // Only those without evaluation yet
            ->orderBy('created_at', 'desc')
            ->get();

        return view('evaluations.index', compact('applicants'));
    }

    /**
     * Show the evaluation form for a specific applicant.
     */
    public function create(Applicant $applicant)
    {
        // Only allow evaluation if applicant is approved and not yet evaluated
        if ($applicant->status !== 'approved') {
            return redirect()->route('evaluations.index')
                ->with('error', 'This applicant is not approved yet. Evaluation is not allowed.');
        }

        if ($applicant->evaluation) {
            return redirect()->route('evaluations.index')
                ->with('error', 'This applicant has already been evaluated.');
        }

        return view('evaluations.create', compact('applicant'));
    }

    /**
     * Store the evaluation.
     */
    public function store(Request $request, Applicant $applicant)
    {
        // Prevent evaluation if not approved or already evaluated
        if ($applicant->status !== 'approved') {
            return redirect()->route('evaluations.index')
                ->with('error', 'This applicant is not approved yet. Evaluation is not allowed.');
        }

        if ($applicant->evaluation) {
            return redirect()->route('evaluations.index')
                ->with('error', 'This applicant has already been evaluated.');
        }

        $validated = $request->validate([
            'education_score' => 'required|integer|min:0|max:100',
            'experience_score' => 'required|integer|min:0|max:100',
            'skills_score' => 'required|integer|min:0|max:100',
            'other_score' => 'nullable|integer|min:0|max:100',
            'comments' => 'nullable|string|max:1000',
        ]);

        $education = $validated['education_score'];
        $experience = $validated['experience_score'];
        $skills = $validated['skills_score'];
        $other = $validated['other_score'] ?? 0;

        // Calculate weighted total
        $total = round(($education * 0.3) + ($experience * 0.4) + ($skills * 0.3) + $other, 2);

        DB::transaction(function () use ($applicant, $validated, $total) {
            // Store evaluation
            Evaluation::create([
                'applicant_id' => $applicant->id,
                'user_id' => Auth::id(),
                'education_score' => $validated['education_score'],
                'experience_score' => $validated['experience_score'],
                'skills_score' => $validated['skills_score'],
                'other_score' => $validated['other_score'] ?? 0,
                'total' => $total,
                'comments' => $validated['comments'] ?? null,
            ]);

            // Update applicant's total score (optional, or keep status as approved)
            $applicant->update([
                'total_score' => $total, // Save this evaluation's total
                // Status remains 'approved' because it was already approved
            ]);
        });

        return redirect()->route('evaluations.index')
            ->with('success', 'Evaluation submitted successfully!');
    }
}
