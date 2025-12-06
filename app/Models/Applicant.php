<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Applicant extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'department',
        'position_applied',
        'resume_path', // Path to uploaded resume
        'notes',
        'total_score', // Optional, for evaluation scoring
        'status',      // e.g., pending, approved, rejected
    ];

    /**
     * Computed attributes to append automatically in JSON
     */
    protected $appends = ['full_name', 'resume_url'];

    /**
     * Relationships
     */

    /**
     * An applicant can have multiple evaluations
     */
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    /**
     * Accessors
     */

    /**
     * Get full name of applicant
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get public URL for resume if exists
     */
    public function getResumeUrlAttribute(): ?string
    {
        return $this->resume_path ? Storage::disk('public')->url($this->resume_path) : null;
    }

    /**
     * Helpers
     */

    /**
     * Check if the applicant has an uploaded resume
     */
    public function hasResume(): bool
    {
        return !empty($this->resume_path) && Storage::disk('public')->exists($this->resume_path);
    }

    /**
     * Delete the associated resume file from storage
     */
    public function deleteResume(): void
    {
        if ($this->hasResume()) {
            Storage::disk('public')->delete($this->resume_path);
            $this->resume_path = null;
            $this->save();
        }
    }

    /**
     * Check if applicant is eligible for evaluation
     * - Must be approved
     * - Must not have existing evaluation
     */
    public function isEvaluable(): bool
    {
        return $this->status === 'approved' && !$this->evaluation;
    }

    /**
     * Get the first evaluation (if exists)
     */
    public function evaluation()
    {
        return $this->hasOne(Evaluation::class);
    }
}
