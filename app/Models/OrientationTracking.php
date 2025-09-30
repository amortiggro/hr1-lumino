<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrientationTracking extends Model
{
    use HasFactory;

    protected $table = 'orientation_tracking';

    protected $fillable = [
        'applicant_id',
        'orientation_type',
        'status',
        'started_at',
        'completed_at',
        'completion_notes',
        'facilitator_id',
        'location'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function facilitator()
    {
        return $this->belongsTo(User::class, 'facilitator_id');
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
