<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class CandidatePipelineHistory extends Model
{
    use HasUuid;

    protected $fillable = ['candidate_id', 'from_stage', 'to_stage', 'moved_by', 'notes', 'moved_at'];

    protected $casts = ['moved_at' => 'datetime'];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function mover()
    {
        return $this->belongsTo(User::class, 'moved_by');
    }
}
