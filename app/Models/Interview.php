<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'applicant_id',
        'candidate_id',
        'interview_round_id',
        'interview_number',
        'job_id',
        'interviewer_id',
        'scheduled_at',
        'duration_minutes',
        'type',
        'status',
        'location',
        'meeting_link',
        'notes',
        'feedback',
        'rating',
        'recommendation',
        'applicant_confirmed',
        'confirmed_at'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'duration_minutes' => 'integer',
        'rating' => 'integer',
        'applicant_confirmed' => 'boolean',
        'confirmed_at' => 'datetime'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function interviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(InterviewFeedback::class);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>', now())
            ->where('status', 'scheduled');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}

