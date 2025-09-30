<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'interview_id',
        'hr_staff_id',
        'applicant_id',
        'interview_type',
        'interview_date',
        'duration_minutes',
        'location',
        'technical_skills',
        'communication_skills',
        'problem_solving',
        'cultural_fit',
        'experience_relevance',
        'overall_rating',
        'recommendation',
        'strengths',
        'weaknesses',
        'notes',
        'recommendations',
        'status',
        'is_requisition_created'
    ];

    protected $casts = [
        'interview_date' => 'datetime',
        'technical_skills' => 'integer',
        'communication_skills' => 'integer',
        'problem_solving' => 'integer',
        'cultural_fit' => 'integer',
        'experience_relevance' => 'integer',
        'overall_rating' => 'integer',
        'duration_minutes' => 'integer',
        'is_requisition_created' => 'boolean',
    ];

    // Relationships
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function interview(): BelongsTo
    {
        return $this->belongsTo(Interview::class);
    }

    public function hrStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_staff_id');
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(ApplicantProfile::class, 'applicant_id');
    }

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(RequisitionToHire::class, 'interview_evaluation_id');
    }

    // Scopes
    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopePassed($query)
    {
        return $query->where('recommendation', 'pass');
    }

    public function scopeFailed($query)
    {
        return $query->where('recommendation', 'fail');
    }

    // Accessors
    public function getOverallScoreAttribute()
    {
        $scores = array_filter([
            $this->technical_skills,
            $this->communication_skills,
            $this->problem_solving,
            $this->cultural_fit,
            $this->experience_relevance
        ]);

        return $scores ? round(array_sum($scores) / count($scores), 1) : null;
    }

    public function getRecommendationTextAttribute()
    {
        return match ($this->recommendation) {
            'pass' => 'Pass',
            'fail' => 'Fail',
            'conditional' => 'Conditional Pass',
            default => 'Not Evaluated'
        };
    }

    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'reviewed' => 'Reviewed',
            default => 'Unknown'
        };
    }
}