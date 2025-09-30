<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicantReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'submitted_by',
        'report_type',
        'title',
        'content',
        'status',
        'recommendation',
        'outcome',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function hrStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
