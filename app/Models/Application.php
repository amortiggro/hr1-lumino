<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use HasFactory;

    public function onboardingSchedules()
    {
        return $this->hasMany(OnboardingSchedule::class);
    }

    protected $fillable = [
        'application_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'position_applied',
        'source',
        'cover_letter',
        'resume_path',
        'status',
        'validation_errors',
        'extracted_data',
        'job_id',
        'applicant_id',
        'applied_at',
        'reviewed_at',
        'reviewed_by',
        'assigned_to',
        'notes',
        'experience_years',
        'current_salary',
        'expected_salary',
        'availability_date',
        'status_history',
        'interview_scheduled_at',
        'interview_completed_at',
        'requisition_submitted_at',
        'final_decision_at',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'availability_date' => 'datetime',
        'current_salary' => 'decimal:2',
        'expected_salary' => 'decimal:2',
        'validation_errors' => 'array',
        'extracted_data' => 'array',
        'status_history' => 'array',
        'interview_scheduled_at' => 'datetime',
        'interview_completed_at' => 'datetime',
        'requisition_submitted_at' => 'datetime',
        'final_decision_at' => 'datetime',
    ];

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class, 'applicant_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    public function onboarding(): HasMany
    {
        return $this->hasMany(ApplicantOnboarding::class);
    }

    public function training(): HasMany
    {
        return $this->hasMany(ApplicantTraining::class);
    }

    public function screeningResults(): HasMany
    {
        return $this->hasMany(ScreeningResult::class);
    }

    public function interviewEvaluations(): HasMany
    {
        return $this->hasMany(InterviewEvaluation::class);
    }

    public function requisitions(): HasMany
    {
        return $this->hasMany(RequisitionToHire::class);
    }

    // Status management methods
    public function updateStatus($newStatus, $notes = null)
    {
        $oldStatus = $this->status;

        // Update status history
        $history = $this->status_history ?? [];
        $history[] = [
            'from' => $oldStatus,
            'to' => $newStatus,
            'changed_at' => now()->toISOString(),
            'notes' => $notes
        ];

        $this->update([
            'status' => $newStatus,
            'status_history' => $history
        ]);

        return $this;
    }

    public function markInterviewScheduled()
    {
        $this->updateStatus('interview_scheduled');
        $this->update(['interview_scheduled_at' => now()]);
    }

    public function markInterviewCompleted()
    {
        $this->updateStatus('interview_completed');
        $this->update(['interview_completed_at' => now()]);
    }

    public function markRequisitionSubmitted()
    {
        $this->updateStatus('requisition_submitted');
        $this->update(['requisition_submitted_at' => now()]);
    }

    public function markUnderReview($type = 'hr')
    {
        $status = $type === 'admin' ? 'under_review_admin' : 'under_review_hr';
        $this->updateStatus($status);
    }

    public function markHired()
    {
        $this->updateStatus('hired');
        $this->update(['final_decision_at' => now()]);
    }

    public function markNotHired()
    {
        $this->updateStatus('not_hired');
        $this->update(['final_decision_at' => now()]);
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            'application_submitted' => 'Application Submitted',
            'under_review' => 'Under Review',
            'interview_scheduled' => 'Interview Scheduled',
            'interview_completed' => 'Interview Completed',
            'under_review_hr' => 'Under HR Review',
            'requisition_submitted' => 'Requisition Submitted',
            'under_review_admin' => 'Under Admin Review',
            'hired' => 'Hired',
            'not_hired' => 'Not Hired',
            'withdrawn' => 'Withdrawn',
            default => ucfirst(str_replace('_', ' ', $this->status))
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'application_submitted' => 'primary',
            'under_review', 'under_review_hr', 'under_review_admin' => 'info',
            'interview_scheduled' => 'warning',
            'interview_completed' => 'secondary',
            'requisition_submitted' => 'dark',
            'hired' => 'success',
            'not_hired' => 'danger',
            'withdrawn' => 'light',
            default => 'secondary'
        };
    }
}

