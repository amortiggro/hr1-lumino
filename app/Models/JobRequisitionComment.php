<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobRequisitionComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_requisition_request_id',
        'user_id',
        'role',
        'comment',
    ];

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(JobRequisitionRequest::class, 'job_requisition_request_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
