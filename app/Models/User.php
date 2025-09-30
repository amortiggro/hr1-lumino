<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'status',
        'profile_picture',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function applications()
    {
        return $this->hasMany(Application::class, 'applicant_id');
    }

    public function postedJobs()
    {
        return $this->hasMany(Job::class, 'posted_by');
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class, 'interviewer_id');
    }

    // HR1 System Relationships
    public function candidateProfile()
    {
        return $this->hasOne(CandidateProfile::class);
    }

    public function assignedApplications()
    {
        return $this->hasMany(Application::class, 'assigned_hr_staff_id');
    }

    public function hiringDecisions()
    {
        return $this->hasMany(HiringDecision::class, 'admin_id');
    }

    public function screeningResults()
    {
        return $this->hasMany(ScreeningResult::class, 'hr_staff_id');
    }

    public function interviewFeedbacks()
    {
        return $this->hasMany(InterviewFeedback::class, 'hr_staff_id');
    }

    public function jobRequisitionRequests()
    {
        return $this->hasMany(JobRequisitionRequest::class, 'hr_staff_id');
    }

    public function performanceAssessments()
    {
        return $this->hasMany(PerformanceMonitoring::class, 'assessor_id');
    }

    public function probationGoals()
    {
        return $this->hasMany(ProbationGoal::class, 'assessed_by');
    }

    public function preBoardingTasks()
    {
        return $this->hasMany(PreBoardingTask::class, 'verified_by');
    }

    // Scopes
    public function scopeApplicants($query)
    {
        return $query->where('role', 'applicant');
    }

    public function scopeHrStaff($query)
    {
        return $query->where('role', 'hr_staff');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }
}
