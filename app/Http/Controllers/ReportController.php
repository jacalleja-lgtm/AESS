<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ApplicantsExport;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function rankings(Request $request)
    {
        // Only include approved applicants
        $query = Applicant::where('status', 'approved');

        // Apply filters
        if ($request->filled('position')) {
            $query->where('position_applied', $request->position);
        }

        if (Schema::hasColumn('applicants', 'department') && $request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('period_start') && $request->filled('period_end')) {
            $query->whereBetween('created_at', [$request->period_start, $request->period_end]);
        }

        $paginatedApplicants = (clone $query)
            ->orderByDesc('total_score')
            ->paginate($request->get('per_page', 10))
            ->withQueryString();

        $chartApplicants = (clone $query)
            ->orderByDesc('total_score')
            ->get();

        // Prepare chart bar widths and colors
        $maxScore = $chartApplicants->max('total_score') ?: 100;
        $chartApplicants->map(function($a) use ($maxScore) {
            $a->barWidth = ($a->total_score / $maxScore) * 100; // %
            $a->barColor = $a->total_score >= 80 ? '#22c55e' : ($a->total_score >= 50 ? '#facc15' : '#ef4444');
            return $a;
        });

        $positions = Applicant::where('status', 'approved')->select('position_applied')->distinct()->pluck('position_applied');
        $departments = Schema::hasColumn('applicants', 'department')
            ? Applicant::where('status', 'approved')->select('department')->distinct()->pluck('department')
            : collect();

        return view('reports.rankings', [
            'paginatedApplicants' => $paginatedApplicants,
            'chartApplicants' => $chartApplicants,
            'positions' => $positions,
            'departments' => $departments,
        ]);
    }

    public function exportCsv(Request $request)
    {
        $applicants = $this->getFilteredApplicants($request);

        $filename = 'rankings.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($applicants) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Email', 'Position', 'Department', 'Total Score']);

            foreach ($applicants as $a) {
                fputcsv($file, [
                    $a->full_name ?? ($a->name ?? '—'),
                    $a->email ?? '—',
                    $a->position_applied ?? '—',
                    $a->department ?? '—',
                    $a->total_score ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        $this->logExport('export_report_csv', $request);

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $applicants = $this->getFilteredApplicants($request);

        $maxScore = $applicants->max('total_score') ?: 100;
        $applicants->map(function($a) use ($maxScore) {
            $a->barWidth = ($a->total_score / $maxScore) * 100; // %
            $a->barColor = $a->total_score >= 80 ? '#22c55e' : ($a->total_score >= 50 ? '#facc15' : '#ef4444');
            return $a;
        });

        $pdf = Pdf::loadView('reports.pdf', [
            'applicants' => $applicants,
        ]);

        $this->logExport('export_report_pdf', $request);

        return $pdf->download('rankings.pdf');
    }

    public function exportExcel(Request $request)
    {
        $applicants = $this->getFilteredApplicants($request);

        $export = new ApplicantsExport($applicants);

        $this->logExport('export_report_excel', $request);

        return Excel::download($export, 'rankings.xlsx');
    }

    protected function getFilteredApplicants(Request $request)
    {
        // Only approved applicants
        $query = Applicant::where('status', 'approved');

        if ($request->filled('position')) {
            $query->where('position_applied', $request->position);
        }

        if (Schema::hasColumn('applicants', 'department') && $request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('period_start') && $request->filled('period_end')) {
            $query->whereBetween('created_at', [$request->period_start, $request->period_end]);
        }

        return $query->orderByDesc('total_score')->get();
    }

    protected function logExport(string $action, Request $request)
    {
        if (class_exists(AuditLog::class)) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'description' => 'Exported applicant rankings',
                'ip' => $request->ip(),
            ]);
        }
    }
}
