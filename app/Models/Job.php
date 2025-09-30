<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use HasFactory;

    protected $table = 'hr_jobs';

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'location',
        'salary_min',
        'salary_max',
        'employment_type',
        'department',
        'status',
        'posted_by',
        'requisition_id',
        'deadline',
        'experience_level',
        'skills_required',
        'benefits',
        'remote_allowed',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'remote_allowed' => 'integer',
    ];

    public function postedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(JobRequisitionRequest::class, 'requisition_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}
