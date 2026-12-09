<?php

namespace App\Http\Controllers;

use App\Models\RubricEvaluation;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use App\Services\GradingCalculationService;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function __construct(private GradingCalculationService $gradingService)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $teamIds = match ($user->role) {
            'student' => TeamMember::where('student_id', $user->id)->pluck('team_id'),
            'supervisor' => Team::where('supervisor_id', $user->id)->pluck('id'),
            default => collect(),
        };

        $rubrics = RubricEvaluation::with(['team', 'student', 'evaluator'])
            ->when($user->role === 'student', fn ($query) => $query->where('student_id', $user->id))
            ->when($user->role === 'supervisor', fn ($query) => $query->whereIn('team_id', $teamIds))
            ->get();

        $teams = $user->role === 'coordinator'
            ? Team::orderBy('group_name')->get()
            : Team::whereIn('id', $teamIds)->orderBy('group_name')->get();

        $students = User::where('role', 'student')
            ->when($user->role === 'student', fn ($query) => $query->whereKey($user->id))
            ->when($user->role === 'supervisor', fn ($query) => $query->whereIn(
                'id',
                TeamMember::whereIn('team_id', $teamIds)->select('student_id')
            ))
            ->orderBy('name')
            ->get();

        return view('evaluations.index', compact('rubrics', 'teams', 'students'));
    }

    public function storeRubric(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'student_id' => 'required|exists:users,id',
            'srs_and_sprint_marks' => 'required|numeric|between:0,2',
            'mvc_implementation_marks' => 'required|numeric|between:0,3',
            'individual_viva_marks' => 'required|numeric|between:0,10',
            'viva_remarks' => 'nullable|string',
        ]);

        $team = Team::findOrFail($validated['team_id']);
        if ($user->role === 'supervisor' && (int) $team->supervisor_id !== (int) $user->id) {
            abort(403, 'You can only evaluate students in teams assigned to you.');
        }

        $student = User::whereKey($validated['student_id'])
            ->where('role', 'student')
            ->firstOrFail();

        if (!TeamMember::where('team_id', $team->id)->where('student_id', $student->id)->exists()) {
            return back()->with('error', 'The selected student does not belong to the specified project team.');
        }

        $rubric = RubricEvaluation::where('team_id', $team->id)
            ->where('student_id', $student->id)
            ->first();

        if ($rubric?->is_finalized) {
            return back()->with('error', 'This student\'s rubric grade has been finalized and cannot be changed.');
        }

        $total = $this->gradingService->calculateRubricTotal(
            (float) $validated['srs_and_sprint_marks'],
            (float) $validated['mvc_implementation_marks'],
            (float) $validated['individual_viva_marks']
        );

        RubricEvaluation::updateOrCreate(
            ['team_id' => $team->id, 'student_id' => $student->id],
            [
                'evaluated_by' => $user->id,
                'srs_and_sprint_marks' => $validated['srs_and_sprint_marks'],
                'mvc_implementation_marks' => $validated['mvc_implementation_marks'],
                'individual_viva_marks' => $validated['individual_viva_marks'],
                'total_marks' => $total,
                'viva_remarks' => $validated['viva_remarks'] ?? null,
            ]
        );

        return back()->with('success', "Evaluation saved. Total: {$total} / 15.00.");
    }

    public function finalizeRubric(RubricEvaluation $rubric)
    {
        $rubric->update(['is_finalized' => true]);

        return back()->with('success', 'Evaluation finalized.');
    }
}
