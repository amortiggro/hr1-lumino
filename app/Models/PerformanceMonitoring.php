<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceMonitoring extends Model
{
    use HasFactory;

    protected $table = 'performance_monitoring';

    protected $fillable = [
        'application_id',
        'assessor_id',
        'assessment_date',
        'assessment_type',
        'overall_score',
        'category_scores',
        'strengths',
        'areas_for_improvement',
        'recommendations',
        'recommendation',
        'hr_reviewed',
        'admin_reviewed'
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'category_scores' => 'array',
        'hr_reviewed' => 'boolean',
        'admin_reviewed' => 'boolean'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessor_id');
    }
}
