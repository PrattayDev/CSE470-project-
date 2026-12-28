<?php

namespace App\Http\Controllers;

use App\Models\DefenseSchedule;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DefenseScheduleController extends Controller
{
    public function index()
    {
        $schedules = DefenseSchedule::with(['team', 'panelMembers'])
            ->orderBy('defense_date')
            ->orderBy('start_time')
            ->get();
        $teams = Team::orderBy('group_name')->get();
        $faculty = User::whereIn('role', ['supervisor', 'coordinator'])
            ->orderBy('name')
            ->get();

        return view('defenses.index', compact('schedules', 'teams', 'faculty'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'defense_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'required|string|max:120',
            'panel_member_ids' => 'required|array|min:1',
            'panel_member_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query->whereIn('role', ['supervisor', 'coordinator'])
                ),
            ],
            'external_examiner_name' => 'required|string|max:120',
            'external_examiner_email' => 'required|email|max:150',
        ]);

        $room = trim($validated['room']);
        $examinerEmail = strtolower(trim($validated['external_examiner_email']));
        $panelMemberIds = array_map('intval', $validated['panel_member_ids']);

        if (
            $validated['defense_date'] === now()->toDateString()
            && $validated['start_time'] <= now()->format('H:i')
        ) {
            return back()->with('error', 'A defense scheduled for today must start in the future.');
        }

        $conflict = DB::transaction(function () use (
            $validated,
            $room,
            $examinerEmail,
            $panelMemberIds
        ) {
            // Serialize same-day checks so concurrent requests cannot claim the same resources.
            DefenseSchedule::where('defense_date', $validated['defense_date'])
                ->lockForUpdate()
                ->get(['id']);

            $overlapping = $this->overlappingSchedules(
                $validated['defense_date'],
                $validated['start_time'],
                $validated['end_time']
            );

            if ($overlapping->whereRaw('LOWER(room) = ?', [strtolower($room)])->exists()) {
                return 'The selected room is already assigned during this time.';
            }

            if ($this->overlappingSchedules(
                $validated['defense_date'],
                $validated['start_time'],
                $validated['end_time']
            )->whereHas('panelMembers', fn ($query) => $query->whereIn('users.id', $panelMemberIds))->exists()) {
                return 'A selected faculty panel member is already scheduled during this time.';
            }

            if ($this->overlappingSchedules(
                $validated['defense_date'],
                $validated['start_time'],
                $validated['end_time']
            )->whereRaw('LOWER(external_examiner_email) = ?', [$examinerEmail])->exists()) {
                return 'The external examiner is already scheduled during this time.';
            }

            $schedule = DefenseSchedule::create([
                'team_id' => $validated['team_id'],
                'defense_date' => $validated['defense_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'room' => $room,
                'external_examiner_name' => trim($validated['external_examiner_name']),
                'external_examiner_email' => $examinerEmail,
                'created_by_id' => Auth::id(),
            ]);
            $schedule->panelMembers()->sync($panelMemberIds);

            return null;
        }, 3);

        if ($conflict !== null) {
            return back()->with('error', $conflict);
        }

        return redirect()->route('defenses.index')->with('success', 'Defense schedule saved.');
    }

    private function overlappingSchedules(string $date, string $startTime, string $endTime): Builder
    {
        return DefenseSchedule::where('defense_date', $date)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);
    }
}
