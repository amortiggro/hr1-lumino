<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProbationGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'title',
        'description',
        'target_date',
        'priority',
        'status',
        'created_by',
        'completed_at',
        'completion_notes'
    ];

    protected $casts = [
        'target_date' => 'datetime',
        'completed_at' => 'datetime'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
