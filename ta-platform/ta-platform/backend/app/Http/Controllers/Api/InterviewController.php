<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Interview;
use App\Models\InterviewEvaluation;
use App\Models\Reminder;
use App\Services\CalendarService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InterviewController extends Controller
{
    public function __construct(
        private NotificationService $notifications,
        private CalendarService $calendar,
    ) {
    }

    public function index(Request $request)
    {
        $query = Interview::with(['candidate', 'vacancy', 'interviewer'])
            ->when($request->date, fn ($q) => $q->whereDate('scheduled_at', $request->date))
            ->when($request->interviewer_id, fn ($q) => $q->where('interviewer_id', $request->interviewer_id));

        return response()->json($query->orderBy('scheduled_at')->paginate(20));
    }

    /**
     * Creates the interview, syncs a calendar invite, and schedules H-1 day and
     * H-1 hour reminders — replacing manual Excel/Word interview sheets (Modul 4).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'candidate_id' => 'required|uuid|exists:candidates,id',
            'vacancy_id' => 'required|uuid|exists:vacancies,id',
            'interviewer_id' => 'required|uuid|exists:users,id',
            'type' => 'required|in:hr_interview,user_interview,technical_test',
            'scheduled_at' => 'required|date|after:now',
            'duration_minutes' => 'nullable|integer|min:15|max:240',
        ]);

        $interview = DB::transaction(function () use ($data, $request) {
            $interview = Interview::create([...$data, 'status' => 'scheduled']);

            $eventId = $this->calendar->createEvent($interview);
            $interview->update(['calendar_event_id' => $eventId]);

            $this->scheduleReminders($interview);

            $this->notifications->send(
                $interview->interviewer,
                'Jadwal interview baru',
                "Interview dengan {$interview->candidate->name} pada {$interview->scheduled_at->format('d M Y H:i')}.",
                'interview_scheduled'
            );

            ActivityLog::record($request->user()->id, 'interview.scheduled', 'Interview', $interview->id);

            return $interview;
        });

        return response()->json($interview->load('candidate', 'vacancy', 'interviewer'), 201);
    }

    /** Digital evaluation form submission — replaces paper/Excel interview scorecards. */
    public function submitEvaluation(Request $request, Interview $interview)
    {
        $data = $request->validate([
            'score' => 'required|integer|min:1|max:10',
            'recommendation' => 'required|in:strong_hire,hire,no_hire,strong_no_hire',
            'notes' => 'nullable|string',
        ]);

        $evaluation = DB::transaction(function () use ($interview, $data, $request) {
            $evaluation = InterviewEvaluation::updateOrCreate(
                ['interview_id' => $interview->id],
                [...$data, 'interviewer_id' => $request->user()->id, 'submitted_at' => now()]
            );

            $interview->update(['status' => 'completed']);
            ActivityLog::record($request->user()->id, 'interview.evaluated', 'Interview', $interview->id);

            return $evaluation;
        });

        return response()->json($evaluation);
    }

    public function cancel(Request $request, Interview $interview)
    {
        $interview->update(['status' => 'cancelled']);
        $this->calendar->cancelEvent($interview->calendar_event_id);
        Reminder::where('reference_type', 'Interview')->where('reference_id', $interview->id)
            ->where('status', 'pending')->update(['status' => 'cancelled']);

        ActivityLog::record($request->user()->id, 'interview.cancelled', 'Interview', $interview->id);

        return response()->json($interview);
    }

    private function scheduleReminders(Interview $interview): void
    {
        $recipients = [$interview->interviewer_id];

        foreach ([$interview->scheduled_at->subDay(), $interview->scheduled_at->subHour()] as $when) {
            if ($when->isFuture()) {
                foreach ($recipients as $recipientId) {
                    Reminder::create([
                        'type' => 'interview_reminder',
                        'reference_type' => 'Interview',
                        'reference_id' => $interview->id,
                        'recipient_id' => $recipientId,
                        'channel' => 'email',
                        'scheduled_at' => $when,
                        'status' => 'pending',
                    ]);
                }
            }
        }
    }
}
