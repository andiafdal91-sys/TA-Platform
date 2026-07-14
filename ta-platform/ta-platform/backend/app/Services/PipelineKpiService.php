<?php

namespace App\Services;

use App\Models\Candidate;

/**
 * Recomputes lightweight KPI signals whenever a candidate's stage changes.
 * Dashboard reads these via DashboardController rather than recomputing
 * on every page load, keeping the dashboard query fast at scale.
 */
class PipelineKpiService
{
    public function recalculateForCandidate(Candidate $candidate): void
    {
        // MVP: KPI is derived on read (see DashboardController@recruitment) directly
        // from candidate_pipeline_history timestamps. This hook exists so that
        // Fase 2 can plug in cached/materialized KPI tables without changing
        // the CandidateController call site.
    }
}
