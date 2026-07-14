<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasUuid;

    public const STAGES = [
        'applied', 'screening', 'hr_interview', 'user_interview',
        'technical_test', 'offering', 'medical_checkup', 'hiring',
        'join', 'rejected',
    ];

    protected $fillable = [
        'vacancy_id', 'name', 'email', 'phone', 'resume_path',
        'source', 'current_stage', 'rejection_reason',
    ];

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function pipelineHistory()
    {
        return $this->hasMany(CandidatePipelineHistory::class)->orderBy('moved_at');
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }
}
