<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Candidate;
use App\Models\CandidatePipelineHistory;
use App\Services\NotificationService;
use App\Services\PipelineKpiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CandidateController extends Controller
{
    public function __construct(
        private NotificationService $notifications,
        private PipelineKpiService $kpi,
    ) {
    }

    /** Kanban board data: candidates grouped by stage for a given vacancy (or all). */
    public function pipeline(Request $request)
    {
        $query = Candidate::with('vacancy')
            ->when($request->vacancy_id, fn ($q) => $q->where('vacancy_id', $request->vacancy_id));

        $candidates = $query->get()->groupBy('current_stage');

        $board = [];
        foreach (Candidate::STAGES as $stage) {
            $board[$stage] = $candidates->get($stage, collect())->values();
        }

        return response()->json($board);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vacancy_id' => 'required|uuid|exists:vacancies,id',
            'name' => 'required|string|max:150',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:30',
            'source' => 'nullable|string|max:50',
            'resume_path' => 'nullable|string',
        ]);

        $candidate = DB::transaction(function () use ($data, $request) {
            $candidate = Candidate::create([...$data, 'current_stage' => 'applied']);

            CandidatePipelineHistory::create([
                'candidate_id' => $candidate->id,
                'from_stage' => null,
                'to_stage' => 'applied',
                'moved_by' => $request->user()->id,
                'moved_at' => now(),
            ]);

            ActivityLog::record($request->user()->id, 'candidate.created', 'Candidate', $candidate->id);

            return $candidate;
        });

        return response()->json($candidate, 201);
    }

    /**
     * Drag & drop stage transition — this single endpoint drives dashboard updates,
     * history logging, notifications, and KPI recalculation (Modul 3 automation rules).
     */
    public function moveStage(Request $request, Candidate $candidate)
    {
        $data = $request->validate([
            'to_stage' => ['required', Rule::in(Candidate::STAGES)],
            'notes' => 'nullable|string',
            'rejection_reason' => 'required_if:to_stage,rejected|nullable|string',
        ]);

        $fromStage = $candidate->current_stage;

        DB::transaction(function () use ($candidate, $data, $fromStage, $request) {
            $candidate->update([
                'current_stage' => $data['to_stage'],
                'rejection_reason' => $data['rejection_reason'] ?? null,
            ]);

            CandidatePipelineHistory::create([
                'candidate_id' => $candidate->id,
                'from_stage' => $fromStage,
                'to_stage' => $data['to_stage'],
                'moved_by' => $request->user()->id,
                'notes' => $data['notes'] ?? null,
                'moved_at' => now(),
            ]);

            ActivityLog::record($request->user()->id, 'candidate.stage_changed', 'Candidate', $candidate->id, [
                'from' => $fromStage, 'to' => $data['to_stage'],
            ]);

            $this->notifyStageChange($candidate, $data['to_stage']);

            // Recalculate cached KPI figures used by the dashboard (time-in-stage, conversion rate).
            $this->kpi->recalculateForCandidate($candidate);

            if ($data['to_stage'] === 'join') {
                dispatch(new \App\Jobs\GenerateProbationSchedule($candidate->id));
            }
        });

        return response()->json($candidate->fresh(['vacancy']));
    }

    public function history(Candidate $candidate)
    {
        return response()->json($candidate->pipelineHistory()->with('mover')->get());
    }

    private function notifyStageChange(Candidate $candidate, string $toStage): void
    {
        $vacancy = $candidate->vacancy;

        $recipients = match ($toStage) {
            'hr_interview', 'user_interview', 'technical_test' => [$vacancy->hiringManager],
            'offering' => [$vacancy->hiringManager, $vacancy->creator],
            'join' => [$vacancy->hiringManager],
            default => [$vacancy->creator],
        };

        foreach (array_filter($recipients) as $recipient) {
            $this->notifications->send(
                $recipient,
                'Update status kandidat',
                "{$candidate->name} pindah ke tahap ".str_replace('_', ' ', $toStage).".",
                'pipeline_update'
            );
        }
    }
}
