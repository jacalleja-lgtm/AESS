<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ------------------------------
        // KPI Stats
        // ------------------------------
        $total = Applicant::count();
        $underReview = Applicant::whereIn('status', ['pending', 'under review'])->count();
        $approved = Applicant::where('status', 'approved')->count();
        $rejected = Applicant::where('status', 'rejected')->count();

        // ------------------------------
        // TOP 5 APPLICANTS (evaluated only, score > 0)
        // ------------------------------
        $topApplicants = Applicant::whereNotNull('total_score')
                            ->where('total_score', '>', 0)
                            ->orderByDesc('total_score')
                            ->take(5)
                            ->get();

        // ------------------------------
        // OTHER APPLICANTS (evaluated only, exclude top 5, lowest score first)
        // ------------------------------
        $topIds = $topApplicants->pluck('id')->toArray();
        $otherApplicants = Applicant::whereNotNull('total_score')
                            ->where('total_score', '>', 0)
                            ->whereNotIn('id', $topIds)
                            ->orderBy('total_score', 'asc')
                            ->get();

        // Only calculate lowest score if there are other applicants
        $lowestScore = $otherApplicants->isNotEmpty() 
                        ? $otherApplicants->first()->total_score 
                        : null;

        // ------------------------------
        // First applicant not evaluated
        // ------------------------------
        $firstApplicant = Applicant::doesntHave('evaluations')->first();

        return view('dashboard', compact(
            'total',
            'underReview',
            'approved',
            'rejected',
            'topApplicants',
            'otherApplicants',
            'firstApplicant',
            'lowestScore'
        ));
    }

    // Optional AJAX refresh endpoint
    public function refreshApplicants(): \Illuminate\Http\JsonResponse
    {
        $topApplicants = Applicant::whereNotNull('total_score')
                            ->where('total_score', '>', 0)
                            ->orderByDesc('total_score')
                            ->take(5)
                            ->get();

        $topIds = $topApplicants->pluck('id')->toArray();
        $otherApplicants = Applicant::whereNotNull('total_score')
                            ->where('total_score', '>', 0)
                            ->whereNotIn('id', $topIds)
                            ->orderBy('total_score', 'asc')
                            ->get();

        // Lowest score among other applicants
        $lowestScore = $otherApplicants->isNotEmpty()
                        ? $otherApplicants->first()->total_score
                        : null;

        return response()->json([
            'topApplicants' => $topApplicants,
            'otherApplicants' => $otherApplicants,
            'lowestScore' => $lowestScore,
        ]);
    }
}
