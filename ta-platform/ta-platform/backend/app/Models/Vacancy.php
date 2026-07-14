<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use HasUuid;

    protected $fillable = [
        'position', 'department_id', 'hiring_manager_id', 'created_by',
        'target_join_date', 'priority', 'employment_type', 'reason_hiring',
        'budget', 'status', 'closed_at',
    ];

    protected $casts = [
        'target_join_date' => 'date',
        'closed_at' => 'datetime',
        'budget' => 'decimal:2',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function hiringManager()
    {
        return $this->belongsTo(User::class, 'hiring_manager_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvals()
    {
        return $this->hasMany(VacancyApproval::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }

    /** Days since vacancy became active — used for Aging Vacancy on dashboard. */
    public function getAgingDaysAttribute(): int
    {
        return (int) $this->created_at->diffInDays(now());
    }
}
