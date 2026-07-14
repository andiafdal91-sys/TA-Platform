<?php

namespace App\Jobs;

use App\Models\ActivityLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Fired automatically when a candidate reaches the "join" stage (Modul 3 → Modul 5
 * automation rule in the PRD). Full probation-evaluation table structure ships in
 * Fase 2; for now this records the trigger so the audit trail is complete and the
 * job can be filled in without touching CandidateController.
 */
class GenerateProbationSchedule implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public string $candidateId)
    {
    }

    public function handle(): void
    {
        ActivityLog::record(null, 'probation.schedule_pending', 'Candidate', $this->candidateId, [
            'note' => 'Probation module (Fase 2) will generate 30/60/90-day evaluation records here.',
        ]);
    }
}
