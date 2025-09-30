<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobSuggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'hiring_manager_id',
        'title',
        'description',
        'requirements',
        'status',
        'forwarded_at',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'forwarded_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function hiringManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hiring_manager_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
