<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ApplicantNotificationMail;

class ApplicantController extends Controller
{
    /**
     * Display a listing of applicants with filters, sorting, and pagination
     */
    public function index(Request $request)
    {
        $query = Applicant::query();

        // Search
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($sq) =>
                $sq->where('first_name', 'like', "%$q%")
                   ->orWhere('last_name', 'like', "%$q%")
                   ->orWhere('email', 'like', "%$q%")
            );
        }

        // Status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Position filter
        if ($request->filled('position') && $request->position !== 'all') {
            $query->where('position_applied', $request->position);
        }

        // Sorting
        $allowedSorts = ['created_at', 'first_name', 'last_name', 'email', 'status'];
        $sort = in_array($request->sort, $allowedSorts) ? $request->sort : 'created_at';
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sort, $direction);

        // Pagination
        $applicants = $query->paginate(10)->withQueryString();

        // Distinct positions for dropdown
        $positions = Applicant::whereNotNull('position_applied')->distinct()->pluck('position_applied');

        // Dashboard counts
        $dashboardCounts = $this->getDashboardCounts();

        // Top applicants
        $topApplicants = Applicant::where('total_score', '>', 0)
            ->orderByDesc('total_score')
            ->take(5)
            ->get();

        $otherApplicants = Applicant::where('total_score', '>', 0)
            ->whereNotIn('id', $topApplicants->pluck('id'))
            ->get();

        return view('applicants.index', array_merge(
            compact('applicants', 'positions', 'topApplicants', 'otherApplicants'),
            $dashboardCounts
        ));
    }

    /**
     * Show the form to create a new applicant
     */
    public function create()
    {
        return view('applicants.create');
    }

    /**
     * Store a newly created applicant
     */
    public function store(Request $request)
    {
        // Validate input
        $data = $request->validate([
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'required|string|max:255',
            'email'            => 'required|email|unique:applicants,email',
            'phone'            => 'nullable|string|max:20',
            'department'       => 'nullable|string|max:255',
            'position_applied' => 'nullable|string|max:255',
            'resume'           => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'notes'            => 'nullable|string',
        ]);

        // Set default values
        $data['total_score'] = 0;
        $data['status'] = 'pending';

        // Handle resume upload
        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        // Create applicant
        $applicant = Applicant::create($data);

        // Log and notify
        $this->logAction('create_applicant', "Created applicant {$applicant->full_name}");
        $this->sendEmail($applicant, "Thank you for applying! We received your application for {$applicant->position_applied}.");

        return redirect()->route('applicants.index')
            ->with('success', 'Applicant added successfully and a notification email was sent.');
    }

    /**
     * Display a specific applicant
     */
    public function show(Applicant $applicant)
    {
        $applicant->load('evaluations.evaluator');
        return view('applicants.show', compact('applicant'));
    }

    /**
     * Show form to edit an applicant
     */
    public function edit(Applicant $applicant)
    {
        return view('applicants.edit', compact('applicant'));
    }

    /**
     * Update an applicant
     */
    public function update(Request $request, Applicant $applicant)
    {
        $data = $request->validate([
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'required|string|max:255',
            'email'            => "required|email|unique:applicants,email,{$applicant->id}",
            'phone'            => 'nullable|string|max:20',
            'department'       => 'nullable|string|max:255',
            'position_applied' => 'nullable|string|max:255',
            'resume'           => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'notes'            => 'nullable|string',
            'status'           => 'nullable|string|in:pending,approved,rejected,hired',
        ]);

        $data['status'] = $request->filled('status') ? $request->status : ($applicant->status ?? 'pending');

        // Handle resume upload
        if ($request->hasFile('resume')) {
            $applicant->deleteResume(); // Remove old file if exists
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        $applicant->update($data);

        $this->logAction('update_applicant', "Updated applicant {$applicant->full_name}");
        $this->sendEmail($applicant, "Your application status has been updated. Please log in to view the details.");

        return redirect()->route('applicants.index')
            ->with('success', 'Applicant updated successfully and a notification email was sent.');
    }

    /**
     * Delete an applicant
     */
    public function destroy(Applicant $applicant)
    {
        $applicant->deleteResume();
        $name = $applicant->full_name;
        $applicant->delete();

        $this->logAction('delete_applicant', "Deleted applicant $name");

        return back()->with('success', 'Applicant deleted successfully.');
    }

    /**
     * Approve an applicant
     */
    public function approve(Applicant $applicant)
    {
        $applicant->update(['status' => 'approved']);
        $this->logAction('approve_applicant', "Approved applicant {$applicant->full_name}");
        $this->sendEmail($applicant, "Your application has been approved.");

        return response()->json($this->getDashboardCounts());
    }

    /**
     * Reject an applicant
     */
    public function reject(Applicant $applicant)
    {
        $applicant->update(['status' => 'rejected']);
        $this->logAction('reject_applicant', "Rejected applicant {$applicant->full_name}");
        $this->sendEmail($applicant, "Your application has been rejected.");

        return response()->json($this->getDashboardCounts());
    }

    /**
     * Dashboard counts
     */
    private function getDashboardCounts(): array
    {
        $statuses = ['total', 'pending', 'approved', 'rejected', 'hired'];
        $counts = [];

        foreach ($statuses as $status) {
            $counts[$status] = $status === 'total'
                ? Applicant::count()
                : Applicant::where('status', $status)->count();
        }

        return $counts;
    }

    /**
     * Log actions in AuditLog
     */
    private function logAction(string $action, string $description): void
    {
        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'description' => $description,
            'ip'          => request()->ip(),
        ]);
    }

    /**
     * Send notification email
     */
    private function sendEmail(Applicant $applicant, string $message): void
    {
        try {
            Mail::to($applicant->email)->send(new ApplicantNotificationMail($applicant, $message));
        } catch (\Exception $e) {
            Log::error("Failed to send email to applicant ID {$applicant->id}: {$e->getMessage()}");
        }
    }
}
