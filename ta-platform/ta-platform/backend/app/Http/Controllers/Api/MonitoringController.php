<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Interview;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    /**
     * Modul 7 — Monitoring Center. One page, everything actionable,
     * so users never need to open a spreadsheet to see what's overdue.
     */
    public function index(Request $request)
    {
        $today = today();

        $vacanciesOverSla = Vacancy::whereIn('status', ['active', 'in_process'])
            ->get()->filter(fn ($v) => $v->aging_days > 30)
            ->map(fn ($v) => ['id' => $v->id, 'position' => $v->position, 'aging_days' => $v->aging_days]);

        $interviewsToday = Interview::with(['candidate', 'interviewer'])
            ->whereDate('scheduled_at', $today)->where('status', 'scheduled')->get();

        $offeringNoResponse = Candidate::with('vacancy')
            ->where('current_stage', 'offering')
            ->where('updated_at', '<', now()->subDays(3))
            ->get();

        $unscheduledCandidates = Candidate::with('vacancy')
            ->whereIn('current_stage', ['screening'])
            ->whereDoesntHave('interviews')
            ->get();

        return response()->json([
            'vacancies_over_sla' => $vacanciesOverSla->values(),
            'interviews_today' => $interviewsToday,
            'offering_no_response' => $offeringNoResponse,
            'candidates_not_scheduled' => $unscheduledCandidates,
            // probation_due, kpi_not_filled, contract_ending populate here once
            // Fase 2 modules (5, 6, 8) ship — endpoint shape already supports them.
        ]);
    }
}
