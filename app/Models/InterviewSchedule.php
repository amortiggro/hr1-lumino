<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewSchedule extends Model
{
    use HasFactory;

    protected $table = 'interview_schedules';

    protected $fillable = [
        'application_id',
        'interviewer_id',
        'scheduled_at',
        'type',
        'location',
        'notes',
        'status',
        'feedback',
        'result'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function interviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }
}
