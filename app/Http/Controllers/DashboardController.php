<?php

namespace App\Http\Controllers;

use App\Models\ConsultationSlot;
use App\Models\MeetingMinute;
use App\Models\RubricEvaluation;
use App\Models\Team;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $teamIds = $user->role === 'student'
            ? TeamMember::where('student_id', $user->id)->pluck('team_id')
            : Team::where('supervisor_id', $user->id)->pluck('id');

        $slots = ConsultationSlot::query()
            ->when($user->role === 'student', function ($query) use ($teamIds) {
                $query->where(function ($query) use ($teamIds) {
                    $query->where('status', 'available')
                        ->orWhereIn('booked_by_team_id', $teamIds);
                });
            })
            ->when($user->role === 'supervisor', fn ($query) => $query->where('supervisor_id', $user->id));
        $minutes = MeetingMinute::query()
            ->when($user->role === 'student', fn ($query) => $query->whereIn('team_id', $teamIds))
            ->when($user->role === 'supervisor', fn ($query) => $query->whereIn('team_id', $teamIds));
        $rubrics = RubricEvaluation::query()
            ->when($user->role === 'student', fn ($query) => $query->where('student_id', $user->id))
            ->when($user->role === 'supervisor', fn ($query) => $query->whereIn('team_id', $teamIds));

        $stats = [
            'available_slots' => (clone $slots)->where('status', 'available')->count(),
            'booked_slots' => (clone $slots)->where('status', 'booked')->count(),
            'completed_slots' => (clone $slots)->where('status', 'completed')->count(),
            'open_action_items' => (clone $minutes)->whereIn('action_status', ['pending', 'in_progress'])->count(),
            'evaluations' => $rubrics->count(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}
