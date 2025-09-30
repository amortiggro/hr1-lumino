<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateProfile extends Model
{
    use HasFactory;

    protected $table = 'candidate_profiles';

    protected $fillable = [
        'user_id',
        'skills',
        'experience',
        'education',
        'skill_score',
        'experience_score',
        'education_score',
        'overall_rank',
        'profile_summary',
        'assigned_hr_staff',
        'profile_complete',
        'last_updated'
    ];

    protected $casts = [
        'skills' => 'array',
        'experience' => 'array',
        'education' => 'array',
        'assigned_hr_staff' => 'array',
        'profile_complete' => 'boolean',
        'last_updated' => 'datetime',
        'skill_score' => 'integer',
        'experience_score' => 'integer',
        'education_score' => 'integer',
        'overall_rank' => 'integer'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
