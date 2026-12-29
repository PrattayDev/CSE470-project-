<?php

namespace Tests\Feature;

use App\Models\RubricEvaluation;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RubricEvaluationTest extends TestCase
{
    use RefreshDatabase;

    private int $userNumber = 0;

    public function test_faculty_can_calculate_and_update_the_official_fifteen_mark_rubric(): void
    {
        $supervisor = $this->createUser('supervisor');
        $student = $this->createUser('student');
        $team = Team::create(['group_name' => 'Rubric Team', 'supervisor_id' => $supervisor->id]);
        TeamMember::create(['team_id' => $team->id, 'student_id' => $student->id]);

        $this->actingAs($supervisor)
            ->post(route('evaluations.rubric.store'), $this->gradeInput($team, $student, [
                'srs_and_sprint_marks' => 2,
                'mvc_implementation_marks' => 3,
                'individual_viva_marks' => 10,
            ]))
            ->assertSessionHas('success');

        $rubric = RubricEvaluation::firstOrFail();
        $this->assertSame(15.0, (float) $rubric->total_marks);

        $this->actingAs($supervisor)
            ->post(route('evaluations.rubric.store'), $this->gradeInput($team, $student, [
                'srs_and_sprint_marks' => 1.5,
                'mvc_implementation_marks' => 2.5,
                'individual_viva_marks' => 8,
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('rubric_evaluations', 1);
        $this->assertSame(12.0, (float) $rubric->fresh()->total_marks);

        $this->actingAs($student)
            ->get(route('evaluations.index'))
            ->assertOk()
            ->assertSee('Rubric Team')
            ->assertSee('12.00 / 15.00');
    }

    public function test_coordinator_can_finalize_grade_and_student_cannot_change_it_afterward(): void
    {
        $supervisor = $this->createUser('supervisor');
        $coordinator = $this->createUser('coordinator');
        $student = $this->createUser('student');
        $team = Team::create(['group_name' => 'Finalized Rubric Team', 'supervisor_id' => $supervisor->id]);
        TeamMember::create(['team_id' => $team->id, 'student_id' => $student->id]);
        $this->actingAs($supervisor)
            ->post(route('evaluations.rubric.store'), $this->gradeInput($team, $student))
            ->assertSessionHas('success');
        $rubric = RubricEvaluation::firstOrFail();

        $this->actingAs($coordinator)
            ->post(route('evaluations.rubric.finalize', $rubric))
            ->assertSessionHas('success');
        $this->actingAs($supervisor)
            ->post(route('evaluations.rubric.store'), $this->gradeInput($team, $student, [
                'individual_viva_marks' => 2,
            ]))
            ->assertSessionHas('error');

        $this->assertTrue($rubric->fresh()->is_finalized);
        $this->assertSame(14.0, (float) $rubric->fresh()->total_marks);
    }

    public function test_rubric_marks_are_bounded_and_student_must_belong_to_selected_team(): void
    {
        $supervisor = $this->createUser('supervisor');
        $student = $this->createUser('student');
        $team = Team::create(['group_name' => 'First Rubric Team', 'supervisor_id' => $supervisor->id]);
        $otherTeam = Team::create(['group_name' => 'Other Rubric Team', 'supervisor_id' => $supervisor->id]);
        TeamMember::create(['team_id' => $team->id, 'student_id' => $student->id]);

        $this->actingAs($supervisor)
            ->post(route('evaluations.rubric.store'), $this->gradeInput($team, $student, [
                'srs_and_sprint_marks' => 2.01,
            ]))
            ->assertSessionHasErrors('srs_and_sprint_marks');
        $this->actingAs($supervisor)
            ->post(route('evaluations.rubric.store'), $this->gradeInput($otherTeam, $student))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('rubric_evaluations', 0);
    }

    private function gradeInput(Team $team, User $student, array $overrides = []): array
    {
        return array_merge([
            'team_id' => $team->id,
            'student_id' => $student->id,
            'srs_and_sprint_marks' => 2,
            'mvc_implementation_marks' => 3,
            'individual_viva_marks' => 9,
            'viva_remarks' => 'Clear explanation of the MVC implementation.',
        ], $overrides);
    }

    private function createUser(string $role): User
    {
        $number = ++$this->userNumber;

        return User::create([
            'student_or_faculty_id' => strtoupper($role) . '-RUBRIC-' . $number,
            'name' => ucfirst($role) . ' Rubric ' . $number,
            'email' => $role . '-rubric-' . $number . '@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }
}
