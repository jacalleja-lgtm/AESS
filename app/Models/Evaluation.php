<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'user_id',
        'education_score',
        'experience_score',
        'skills_score',
        'other_score',
        'total',
        'comments',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
