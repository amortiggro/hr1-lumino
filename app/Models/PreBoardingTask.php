<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreBoardingTask extends Model
{
    use HasFactory;

    protected $table = 'pre_boarding_tasks';

    protected $fillable = [
        'application_id',
        'task_name',
        'description',
        'status',
        'document_path',
        'contract_signed',
        'contract_signed_at',
        'verified_by',
        'verified_at',
        'verification_notes'
    ];

    protected $casts = [
        'contract_signed' => 'boolean',
        'contract_signed_at' => 'datetime',
        'verified_at' => 'datetime'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
