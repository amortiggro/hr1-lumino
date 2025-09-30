<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProbationReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'feedback_type',
        'performance_rating',
        'strengths',
        'areas_for_improvement',
        'recommendation',
        'notes',
        'reviewed_by',
        'reviewed_at'
    ];

    protected $casts = [
        'performance_rating' => 'integer',
        'reviewed_at' => 'datetime'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}






