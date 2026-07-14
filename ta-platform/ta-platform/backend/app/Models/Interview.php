<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    use HasUuid;

    protected $fillable = [
        'candidate_id', 'vacancy_id', 'interviewer_id', 'type',
        'scheduled_at', 'duration_minutes', 'calendar_event_id', 'status',
    ];

    protected $casts = ['scheduled_at' => 'datetime'];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    public function evaluation()
    {
        return $this->hasOne(InterviewEvaluation::class);
    }
}
