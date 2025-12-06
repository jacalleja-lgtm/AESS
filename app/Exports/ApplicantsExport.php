<?php

namespace App\Exports;

use App\Models\Applicant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Collection;

class ApplicantsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * Return a collection of applicants for export.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return Applicant::orderBy('total_score', 'desc')
            ->get()
            ->map(function ($applicant) {
                return [
                    'full_name' => $applicant->full_name,
                    'email' => $applicant->email,
                    'position_applied' => $applicant->position_applied,
                    'department' => $applicant->department,
                    'total_score' => $applicant->total_score,
                ];
            });
    }

    public function headings(): array
    {
        return ['Full Name', 'Email', 'Position', 'Department', 'Total Score'];
    }
}
