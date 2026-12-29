<?php

namespace App\Http\Controllers;

use App\Models\PeerEvaluation;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeerEvaluationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $teams = Team::whereHas('teamMembers', fn ($query) => $query->where('student_id', $user->id))
            ->orderBy('group_name')
            ->get();

        $selectedTeam = null;
        $members = collect();
        $evaluations = collect();
        $evaluatedMemberIds = [];
        $weightages = collect();

        if ($teams->isNotEmpty()) {
            $requestedTeamId = $request->query('team_id');
            if ($requestedTeamId !== null && !$teams->contains('id', (int) $requestedTeamId)) {
                abort(403);
            }

            $selectedTeam = $requestedTeamId === null
                ? $teams->first()
                : $teams->firstWhere('id', (int) $requestedTeamId);

            $memberIds = TeamMember::where('team_id', $selectedTeam->id)
                ->pluck('student_id');
            $members = User::whereIn('id', $memberIds)
                ->where('role', 'student')
                ->orderBy('name')
                ->get();
            $evaluations = PeerEvaluation::with(['evaluator', 'evaluatee'])
                ->where('team_id', $selectedTeam->id)
                ->orderByDesc('created_at')
                ->get();
            $evaluatedMemberIds = $evaluations
                ->where('evaluator_id', $user->id)
                ->pluck('evaluatee_id')
                ->all();

            $averages = [];
            foreach ($members as $member) {
                $received = $evaluations->where('evaluatee_id', $member->id);
                if ($received->isNotEmpty()) {
                    $averages[$member->id] = $received->avg(
                        fn (PeerEvaluation $evaluation) => (
                            $evaluation->coding_contribution
                            + $evaluation->sprint_reliability
                            + $evaluation->documentation_contribution
                        ) / 3
                    );
                }
            }

            $averageTotal = array_sum($averages);
            if ($averageTotal > 0) {
                $weightages = collect($averages)->map(
                    fn (float $average) => round(($average / $averageTotal) * 100, 2)
                );
            }
        }

        // Students only see the scores they gave; the totals above still use every evaluation
        $evaluations = $evaluations->where('evaluator_id', $user->id)->values();

        return view('peer-evaluations.index', compact(
            'teams',
            'selectedTeam',
            'members',
            'evaluations',
            'evaluatedMemberIds',
            'weightages'
        ));
    }

    public function store(Request $request, Team $team)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'evaluatee_id' => 'required|integer|exists:users,id',
            'coding_contribution' => 'required|integer|min:1|max:10',
            'sprint_reliability' => 'required|integer|min:1|max:10',
            'documentation_contribution' => 'required|integer|min:1|max:10',
        ]);

        $targetId = (int) $validated['evaluatee_id'];
        if (
            $targetId === (int) $user->id
            || !TeamMember::where('team_id', $team->id)->where('student_id', $user->id)->exists()
            || !TeamMember::where('team_id', $team->id)->where('student_id', $targetId)->exists()
            || !User::whereKey($targetId)->where('role', 'student')->exists()
        ) {
            return back()->with('error', 'You can only evaluate another student on your own team.');
        }

        $created = DB::transaction(function () use ($team, $user, $targetId, $validated) {
            Team::whereKey($team->id)->lockForUpdate()->firstOrFail();

            $alreadySubmitted = PeerEvaluation::where('team_id', $team->id)
                ->where('evaluator_id', $user->id)
                ->where('evaluatee_id', $targetId)
                ->exists();

            if ($alreadySubmitted) {
                return false;
            }

            PeerEvaluation::create([
                'team_id' => $team->id,
                'evaluator_id' => $user->id,
                'evaluatee_id' => $targetId,
                'coding_contribution' => $validated['coding_contribution'],
                'sprint_reliability' => $validated['sprint_reliability'],
                'documentation_contribution' => $validated['documentation_contribution'],
            ]);

            return true;
        });

        if (!$created) {
            return back()->with('error', 'You have already evaluated this teammate.');
        }

        return redirect()
            ->route('peer-evaluations.index', ['team_id' => $team->id])
            ->with('success', 'Peer evaluation submitted.');
    }
}
