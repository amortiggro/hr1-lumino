<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterviewFeedback extends Model
{
    use HasFactory;

    protected $table = 'interview_feedbacks';

    protected $fillable = [
        'interview_id',
        'hr_staff_id',
        'feedback_type',
        'rating',
        'strengths',
        'weaknesses',
        'recommendation',
        'notes',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    // Relationships
    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }

    public function hrStaff()
    {
        return $this->belongsTo(User::class, 'hr_staff_id');
    }
}