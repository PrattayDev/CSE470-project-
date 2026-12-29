<?php

namespace App\Http\Controllers;

use App\Models\RubricEvaluation;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use App\Services\GradingCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function __construct(private GradingCalculationService $gradingService)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $rubrics = RubricEvaluation::with(['team', 'student', 'evaluator'])
            ->when($user->role === 'student', fn ($query) => $query->where('student_id', $user->id))
            ->orderBy('team_id')
            ->orderBy('student_id')
            ->get();
        $teams = Team::orderBy('group_name')->get();
        $students = User::where('role', 'student')->orderBy('name')->get();

        return view('evaluations.index', compact('rubrics', 'teams', 'students'));
    }

    public function storeRubric(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['supervisor', 'coordinator'], true)) {
            abort(403);
        }

        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'student_id' => 'required|exists:users,id',
            'srs_and_sprint_marks' => 'required|numeric|between:0,2',
            'mvc_implementation_marks' => 'required|numeric|between:0,3',
            'individual_viva_marks' => 'required|numeric|between:0,10',
            'viva_remarks' => 'nullable|string|max:10000',
        ]);

        if (!Team::findOrFail($validated['team_id'])->canBeManagedBy($user)) {
            return back()->with('error', 'Access denied: You can only grade teams you supervise.');
        }

        $student = User::findOrFail($validated['student_id']);
        if ($student->role !== 'student') {
            return back()->with('error', 'Rubric grades can only be recorded for student accounts.');
        }

        $inTeam = TeamMember::where('team_id', $validated['team_id'])
            ->where('student_id', $student->id)
            ->exists();
        if (!$inTeam) {
            return back()->with('error', 'The selected student is not a member of the selected team.');
        }

        $rubric = RubricEvaluation::where('team_id', $validated['team_id'])
            ->where('student_id', $student->id)
            ->first();
        if ($rubric?->is_finalized) {
            return back()->with('error', 'This rubric grade has been finalized and cannot be changed.');
        }

        $total = $this->gradingService->calculateRubricTotal(
            (float) $validated['srs_and_sprint_marks'],
            (float) $validated['mvc_implementation_marks'],
            (float) $validated['individual_viva_marks']
        );

        RubricEvaluation::updateOrCreate(
            ['team_id' => $validated['team_id'], 'student_id' => $student->id],
            [
                'evaluated_by' => $user->id,
                'srs_and_sprint_marks' => $validated['srs_and_sprint_marks'],
                'mvc_implementation_marks' => $validated['mvc_implementation_marks'],
                'individual_viva_marks' => $validated['individual_viva_marks'],
                'total_marks' => $total,
                'viva_remarks' => $validated['viva_remarks'] ?? null,
            ]
        );

        return back()->with('success', sprintf('Rubric grade saved: %.2f / 15.00.', $total));
    }

    public function finalizeRubric(Request $request, RubricEvaluation $rubric)
    {
        if (Auth::user()?->role !== 'coordinator') {
            abort(403);
        }

        $rubric->update(['is_finalized' => true]);

        return back()->with('success', 'Rubric grade finalized and locked.');
    }
}
