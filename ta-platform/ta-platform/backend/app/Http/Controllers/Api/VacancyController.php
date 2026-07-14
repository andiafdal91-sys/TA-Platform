<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Vacancy;
use App\Models\VacancyApproval;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VacancyController extends Controller
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function index(Request $request)
    {
        $query = Vacancy::with(['department', 'hiringManager', 'creator'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->department_id, fn ($q) => $q->where('department_id', $request->department_id));

        // Hiring managers / department heads only see their own department's vacancies.
        $user = $request->user();
        if ($user->hasAnyRole(['hiring_manager', 'department_head'])) {
            $query->where('department_id', $user->department_id);
        }

        return response()->json($query->latest()->paginate(20));
    }

    public function show(Vacancy $vacancy)
    {
        return response()->json($vacancy->load(['department', 'hiringManager', 'creator', 'approvals.approver', 'candidates']));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'position' => 'required|string|max:150',
            'department_id' => 'required|uuid|exists:departments,id',
            'hiring_manager_id' => 'required|uuid|exists:users,id',
            'target_join_date' => 'required|date|after:today',
            'priority' => 'required|in:low,medium,high,urgent',
            'employment_type' => 'required|in:permanent,contract,internship',
            'reason_hiring' => 'nullable|string',
            'budget' => 'nullable|numeric|min:0',
        ]);

        $vacancy = DB::transaction(function () use ($data, $request) {
            $vacancy = Vacancy::create([
                ...$data,
                'created_by' => $request->user()->id,
                'status' => 'draft',
            ]);

            ActivityLog::record($request->user()->id, 'vacancy.created', 'Vacancy', $vacancy->id);

            return $vacancy;
        });

        return response()->json($vacancy, 201);
    }

    /** Submit a draft vacancy into the approval workflow. */
    public function submit(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->status === 'draft', 422, 'Hanya vacancy berstatus draft yang bisa disubmit.');

        DB::transaction(function () use ($vacancy, $request) {
            $vacancy->update(['status' => 'pending_hr_approval']);

            $hrManagers = \App\Models\User::whereHas('role', fn ($q) => $q->where('slug', 'hr_manager'))->get();
            foreach ($hrManagers as $hr) {
                VacancyApproval::create([
                    'vacancy_id' => $vacancy->id,
                    'approver_id' => $hr->id,
                    'role' => 'hr_manager',
                    'decision' => 'pending',
                ]);
                $this->notifications->send($hr, 'Approval vacancy diperlukan', "Vacancy \"{$vacancy->position}\" menunggu persetujuan Anda.", 'vacancy_approval');
            }

            ActivityLog::record($request->user()->id, 'vacancy.submitted', 'Vacancy', $vacancy->id);
        });

        return response()->json($vacancy->fresh());
    }

    /** HR Manager or Director approves/rejects. */
    public function decide(Request $request, Vacancy $vacancy)
    {
        $data = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'notes' => 'nullable|string',
        ]);

        $approval = VacancyApproval::where('vacancy_id', $vacancy->id)
            ->where('approver_id', $request->user()->id)
            ->where('decision', 'pending')
            ->firstOrFail();

        DB::transaction(function () use ($approval, $data, $vacancy, $request) {
            $approval->update([
                'decision' => $data['decision'],
                'notes' => $data['notes'] ?? null,
                'decided_at' => now(),
            ]);

            if ($data['decision'] === 'rejected') {
                $vacancy->update(['status' => 'rejected']);
            } elseif ($approval->role === 'hr_manager') {
                // If budget requires director approval, route it; otherwise activate directly.
                if ($vacancy->budget && $vacancy->budget >= 100_000_000) {
                    $vacancy->update(['status' => 'pending_director_approval']);
                    $directors = \App\Models\User::whereHas('role', fn ($q) => $q->where('slug', 'director'))->get();
                    foreach ($directors as $d) {
                        VacancyApproval::create([
                            'vacancy_id' => $vacancy->id,
                            'approver_id' => $d->id,
                            'role' => 'director',
                            'decision' => 'pending',
                        ]);
                        $this->notifications->send($d, 'Approval vacancy diperlukan', "Vacancy \"{$vacancy->position}\" menunggu persetujuan Anda.", 'vacancy_approval');
                    }
                } else {
                    $vacancy->update(['status' => 'active']);
                }
            } elseif ($approval->role === 'director') {
                $vacancy->update(['status' => 'active']);
            }

            ActivityLog::record($request->user()->id, 'vacancy.'.$data['decision'], 'Vacancy', $vacancy->id, ['notes' => $data['notes'] ?? null]);
        });

        return response()->json($vacancy->fresh('approvals'));
    }

    public function close(Request $request, Vacancy $vacancy)
    {
        $vacancy->update(['status' => 'closed', 'closed_at' => now()]);
        ActivityLog::record($request->user()->id, 'vacancy.closed', 'Vacancy', $vacancy->id);

        return response()->json($vacancy);
    }
}
