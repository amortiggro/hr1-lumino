<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OnboardingSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'employee_name',
        'start_date',
        'end_date',
        'duration_days',
        'status',
        'scheduled_by',
        'assigned_hr_staff',
        'ai_generated',
        'priority',
        'department',
        'position',
        'onboarding_type',
        'notes',
        'conflicts_resolved',
        'completion_percentage'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'duration_days' => 'integer',
        'ai_generated' => 'boolean',
        'conflicts_resolved' => 'boolean',
        'completion_percentage' => 'integer',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function scheduledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    public function assignedHrStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_hr_staff');
    }

    public function onboardingTasks(): HasMany
    {
        return $this->hasMany(OnboardingTask::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeAiGenerated($query)
    {
        return $query->where('ai_generated', true);
    }

    public function scopeManual($query)
    {
        return $query->where('ai_generated', false);
    }
}







