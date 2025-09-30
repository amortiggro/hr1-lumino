<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JobRequisitionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'hr_staff_id',
        'title',
        'department',
        'location',
        'number_of_positions',
        'position_type',
        'urgency',
        'salary_min',
        'salary_max',
        'budget_range',
        'deadline',
        'job_description',
        'requirements',
        'preferred_qualifications',
        'skills_required',
        'justification',
        'experience_level',
        'remote_allowed',
        'benefits',
        'status',
        'admin_notes',
        'submitted_at',
        'approved_at',
        'rejected_at'
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'budget_range' => 'decimal:2',
        'deadline' => 'datetime',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'remote_allowed' => 'integer'
    ];

    public function getRouteKeyName()
    {
        return 'id';
    }

    public function hrStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_staff_id');
    }

    public function createdJob(): HasOne
    {
        return $this->hasOne(Job::class, 'requisition_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
