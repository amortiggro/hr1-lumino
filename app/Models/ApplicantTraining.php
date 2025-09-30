<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantTraining extends Model
{
    use HasFactory;

    protected $table = 'applicant_training';

    protected $fillable = [
        'applicant_id',
        'module_name',
        'module_description',
        'status',
        'started_at',
        'completed_at',
        'completion_notes',
        'score',
        'max_score'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'score' => 'integer',
        'max_score' => 'integer'
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function getCompletionPercentageAttribute()
    {
        if ($this->status === 'completed') {
            return 100;
        }

        if ($this->status === 'in_progress') {
            return 50; // Default progress
        }

        return 0;
    }
}

