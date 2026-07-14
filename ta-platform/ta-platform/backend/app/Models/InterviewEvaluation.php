<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class InterviewEvaluation extends Model
{
    use HasUuid;

    protected $fillable = ['interview_id', 'interviewer_id', 'score', 'recommendation', 'notes', 'submitted_at'];

    protected $casts = ['submitted_at' => 'datetime'];

    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }
}
