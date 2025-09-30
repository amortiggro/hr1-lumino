<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantOnboarding extends Model
{
    use HasFactory;

    protected $table = 'applicant_onboarding';

    protected $fillable = [
        'applicant_id',
        'onboarding_schedule_id',
        'status',
        'contract_signed',
        'contract_signed_at',
        'documents',
        'start_date',
        'completion_date',
        'notes'
    ];

    protected $casts = [
        'contract_signed' => 'boolean',
        'contract_signed_at' => 'datetime',
        'documents' => 'array',
        'start_date' => 'date',
        'completion_date' => 'date'
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function onboardingSchedule()
    {
        return $this->belongsTo(OnboardingSchedule::class);
    }

    public function onboardingTasks()
    {
        return $this->hasMany(OnboardingTask::class);
    }
}

