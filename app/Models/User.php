<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin, evaluator, hr
    ];

    /**
     * Attributes that should be hidden for arrays / JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Automatically hashes passwords on assignment
    ];

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if the user is an evaluator.
     */
    public function isEvaluator(): bool
    {
        return $this->role === 'evaluator';
    }

    /**
     * Check if the user is HR.
     */
    public function isHr(): bool
    {
        return $this->role === 'hr';
    }

    /**
     * Generic role checker.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Optional: Return the guard name based on role.
     */
    public function guardName(): string
    {
        return $this->role === 'admin' ? 'admin' : 'web';
    }

    /**
     * Relationships
     */

    // User → many Applicants
    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }

    // User → many Audit Logs
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // User → many Evaluations
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
