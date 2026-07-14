<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /** Modul 1 — Recruitment Dashboard. All figures computed live, no manual rekap. */
    public function recruitment(Request $request)
    {
        $departmentId = $request->department_id;

        $vacancies = Vacancy::when($departmentId, fn ($q) => $q->where('department_id', $departmentId));

        $openCount = (clone $vacancies)->whereIn('status', ['active', 'in_process'])->count();
        $closedCount = (clone $vacancies)->where('status', 'closed')->count();

        $timeToFill = (clone $vacancies)->where('status', 'closed')->whereNotNull('closed_at')
            ->get()->avg(fn ($v) => $v->created_at->diffInDays($v->closed_at));

        $candidateBase = Candidate::whereHas('vacancy', fn ($q) => $departmentId ? $q->where('department_id', $departmentId) : $q);

        $pipeline = (clone $candidateBase)->select('current_stage', DB::raw('count(*) as total'))
            ->groupBy('current_stage')->pluck('total', 'current_stage');

        $joined = (clone $candidateBase)->where('current_stage', 'join')->count();
        $rejected = (clone $candidateBase)->where('current_stage', 'rejected')->count();
        $offering = (clone $candidateBase)->where('current_stage', 'offering')->count();

        $agingVacancies = (clone $vacancies)->whereIn('status', ['active', 'in_process'])
            ->get()->filter(fn ($v) => $v->aging_days > 30)->values();

        $byDepartment = Vacancy::select('department_id', DB::raw('count(*) as total'))
            ->whereIn('status', ['active', 'in_process'])
            ->groupBy('department_id')->with('department:id,name')->get();

        return response()->json([
            'vacancy_open' => $openCount,
            'vacancy_closed' => $closedCount,
            'time_to_fill_avg_days' => round($timeToFill ?? 0, 1),
            'candidate_pipeline' => $pipeline,
            'offer_offering' => $offering,
            'candidate_join' => $joined,
            'candidate_rejected' => $rejected,
            'aging_vacancy' => $agingVacancies->map(fn ($v) => [
                'id' => $v->id, 'position' => $v->position, 'aging_days' => $v->aging_days,
            ]),
            'hiring_progress_per_department' => $byDepartment,
        ]);
    }
}
