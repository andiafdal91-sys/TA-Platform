<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class VacancyApproval extends Model
{
    use HasUuid;

    protected $fillable = ['vacancy_id', 'approver_id', 'role', 'decision', 'notes', 'decided_at'];

    protected $casts = ['decided_at' => 'datetime'];

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
