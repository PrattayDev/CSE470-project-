<?php

namespace Tests\Feature;

use App\Models\PeerEvaluation;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PeerEvaluationTest extends TestCase
{
    use RefreshDatabase;

    private int $userNumber = 0;

    public function test_teammates_can_submit_one_rating_per_other_member_and_see_normalized_weightages(): void
    {
        [$team, $first, $second] = $this->createTeamWithStudents();

        $this->actingAs($first)
            ->post(route('peer-evaluations.store', $team), [
                'evaluatee_id' => $second->id,
                'coding_contribution' => 10,
                'sprint_reliability' => 10,
                'documentation_contribution' => 10,
            ])
            ->assertRedirect(route('peer-evaluations.index', ['team_id' => $team->id]))
            ->assertSessionHas('success');

        $this->actingAs($second)
            ->post(route('peer-evaluations.store', $team), [
                'evaluatee_id' => $first->id,
                'coding_contribution' => 5,
                'sprint_reliability' => 5,
                'documentation_contribution' => 5,
            ])
            ->assertSessionHas('success');

        $this->actingAs($first)
            ->get(route('peer-evaluations.index', ['team_id' => $team->id]))
            ->assertOk()
            ->assertSee('66.67%')
            ->assertSee('33.33%')
            ->assertSee('Evaluation history');

        $this->assertDatabaseCount('peer_evaluations', 2);
    }

    public function test_duplicate_self_and_non_team_evaluations_are_rejected(): void
    {
        [$team, $student, $teammate] = $this->createTeamWithStudents();
        $outsider = $this->createStudent();

        $evaluation = [
            'evaluatee_id' => $teammate->id,
            'coding_contribution' => 7,
            'sprint_reliability' => 8,
            'documentation_contribution' => 9,
        ];

        $this->actingAs($student)
            ->post(route('peer-evaluations.store', $team), $evaluation)
            ->assertSessionHas('success');
        $this->actingAs($student)
            ->post(route('peer-evaluations.store', $team), $evaluation)
            ->assertSessionHas('error');
        $this->actingAs($student)
            ->post(route('peer-evaluations.store', $team), array_merge($evaluation, [
                'evaluatee_id' => $student->id,
            ]))
            ->assertSessionHas('error');
        $this->actingAs($student)
            ->post(route('peer-evaluations.store', $team), array_merge($evaluation, [
                'evaluatee_id' => $outsider->id,
            ]))
            ->assertSessionHas('error');
        $this->actingAs($outsider)
            ->post(route('peer-evaluations.store', $team), $evaluation)
            ->assertSessionHas('error');

        $this->assertDatabaseCount('peer_evaluations', 1);
    }

    public function test_peer_scores_must_be_between_one_and_ten(): void
    {
        [$team, $student, $teammate] = $this->createTeamWithStudents();

        $this->actingAs($student)
            ->post(route('peer-evaluations.store', $team), [
                'evaluatee_id' => $teammate->id,
                'coding_contribution' => 0,
                'sprint_reliability' => 10,
                'documentation_contribution' => 10,
            ])
            ->assertSessionHasErrors('coding_contribution');

        $this->assertDatabaseCount('peer_evaluations', 0);
    }

    private function createTeamWithStudents(): array
    {
        $team = Team::create(['group_name' => 'Peer Evaluation Team']);
        $first = $this->createStudent();
        $second = $this->createStudent();
        TeamMember::create(['team_id' => $team->id, 'student_id' => $first->id]);
        TeamMember::create(['team_id' => $team->id, 'student_id' => $second->id]);

        return [$team, $first, $second];
    }

    private function createStudent(): User
    {
        $number = ++$this->userNumber;

        return User::create([
            'student_or_faculty_id' => 'PEER-' . $number,
            'name' => 'Peer Student ' . $number,
            'email' => 'peer' . $number . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}
