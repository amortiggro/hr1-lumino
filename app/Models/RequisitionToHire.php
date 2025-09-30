<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Mail;

class RequisitionToHire extends Model
{
    use HasFactory;

    protected $table = 'requisition_to_hire';

    protected $fillable = [
        'application_id',
        'interview_evaluation_id',
        'hr_staff_id',
        'applicant_id',
        'job_id',
        'requisition_number',
        'recommendation',
        'justification',
        'hr_notes',
        'salary_recommendation',
        'proposed_start_date',
        'reviewed_by',
        'admin_decision',
        'admin_notes',
        'reviewed_at',
        'status',
        'submitted_at'
    ];

    protected $casts = [
        'proposed_start_date' => 'date',
        'reviewed_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    // Relationships
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function interviewEvaluation(): BelongsTo
    {
        return $this->belongsTo(InterviewEvaluation::class);
    }

    public function hrStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_staff_id');
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(ApplicantProfile::class, 'applicant_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeDeclined($query)
    {
        return $query->where('status', 'declined');
    }

    public function scopeForHire($query)
    {
        return $query->where('recommendation', 'hire');
    }

    // Accessors
    public function getRecommendationTextAttribute()
    {
        return match ($this->recommendation) {
            'hire' => 'Recommend for Hire',
            'do_not_hire' => 'Do Not Hire',
            default => 'Not Specified'
        };
    }

    public function getAdminDecisionTextAttribute()
    {
        return match ($this->admin_decision) {
            'pending' => 'Pending Review',
            'approved' => 'Approved',
            'declined' => 'Declined',
            default => 'Not Reviewed'
        };
    }

    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'under_review' => 'Under Review',
            'approved' => 'Approved',
            'declined' => 'Declined',
            default => 'Unknown'
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'warning',
            'under_review' => 'info',
            'approved' => 'success',
            'declined' => 'danger',
            default => 'secondary'
        };
    }

    // Methods
    public function generateRequisitionNumber()
    {
        $prefix = 'REQ';
        $year = date('Y');
        $month = date('m');
        $count = static::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count() + 1;

        return $prefix . $year . $month . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function markAsSubmitted()
    {
        $this->update([
            'status' => 'under_review',
            'submitted_at' => now()
        ]);
    }

    public function approve($adminId, $notes = null)
    {
        $this->update([
            'admin_decision' => 'approved',
            'status' => 'approved',
            'reviewed_by' => $adminId,
            'admin_notes' => $notes,
            'reviewed_at' => now()
        ]);

        // Move the applicant into pre-boarding workflow
        $this->application->update([
            'status' => 'pre_boarding'
        ]);

        // Send congratulatory email and pre-boarding reminder
        $this->sendHiringEmails();
    }

    public function decline($adminId, $notes = null)
    {
        $this->update([
            'admin_decision' => 'declined',
            'status' => 'declined',
            'reviewed_by' => $adminId,
            'admin_notes' => $notes,
            'reviewed_at' => now()
        ]);

        // Update application status
        $this->application->update([
            'status' => 'not_hired',
            'final_decision_at' => now()
        ]);
    }

    /**
     * Send congratulatory email and pre-boarding reminder when hired
     */
    private function sendHiringEmails()
    {
        try {
            $application = $this->application;
            $applicant = $application->applicant;
            $job = $application->job;

            // Prepare email data
            $emailData = [
                'applicant_name' => $applicant->name,
                'position' => $job->title,
                'department' => $job->department ?? 'To be confirmed',
                'start_date' => $application->start_date ?? 'To be confirmed',
                'company_name' => 'HR Management System'
            ];

            // Send congratulatory email
            \Mail::send('emails.hiring-congratulations', $emailData, function ($message) use ($applicant, $job) {
                $message->to($applicant->email, $applicant->name)
                    ->subject("🎉 Congratulations! Welcome to the Team - {$job->title} Position");
            });

            // Send pre-boarding reminder email
            $preBoardingData = array_merge($emailData, [
                'document_deadline' => now()->addDays(3)->format('l, F j, Y'),
                'orientation_date' => $application->start_date ?? 'First day of employment'
            ]);

            \Mail::send('emails.pre-boarding-reminder', $preBoardingData, function ($message) use ($applicant, $job) {
                $message->to($applicant->email, $applicant->name)
                    ->subject("📋 Pre-Boarding Instructions - {$job->title} Position");
            });

            \Log::info("Hiring emails sent successfully to {$applicant->email} for position {$job->title}");

        } catch (\Exception $e) {
            \Log::error("Failed to send hiring emails: " . $e->getMessage(), [
                'application_id' => $this->application_id,
                'applicant_email' => $this->application->applicant->email ?? 'unknown'
            ]);
            // Don't throw the exception - email failure shouldn't break the hiring process
        }
    }
}