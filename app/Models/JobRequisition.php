<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobRequisition extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'department',
        'position_type',
        'urgency',
        'budget_approved',
        'justification',
        'requirements',
        'preferred_qualifications',
        'requested_by',
        'approved_by',
        'status',
        'submitted_at',
        'approved_at',
        'rejection_reason'
    ];

    protected $casts = [
        'budget_approved' => 'decimal:2',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class, 'requisition_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}

