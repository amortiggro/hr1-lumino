<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScreeningResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'application_id',
        'hr_staff_id',
        'status',
        'result',
        'screening_type',
        'score',
        'skills_rating',
        'education_rating',
        'experience_rating',
        'communication_rating',
        'overall_rating',
        'notes',
        'recommendation',
        'forwarded_to_admin',
        'screened_at'
    ];

    protected $casts = [
        'screened_at' => 'datetime',
        'skills_rating' => 'integer',
        'education_rating' => 'integer',
        'experience_rating' => 'integer',
        'communication_rating' => 'integer',
        'overall_rating' => 'integer',
        'forwarded_to_admin' => 'boolean'
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function hrStaff()
    {
        return $this->belongsTo(User::class, 'hr_staff_id');
    }
}
