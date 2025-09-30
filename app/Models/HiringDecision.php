<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HiringDecision extends Model
{
    use HasFactory;

    protected $table = 'hiring_decisions';

    protected $fillable = [
        'application_id',
        'decision',
        'admin_id',
        'decision_notes',
        'decision_date',
        'email_sent',
        'email_sent_at'
    ];

    protected $casts = [
        'decision_date' => 'datetime',
        'email_sent_at' => 'datetime',
        'email_sent' => 'boolean'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
