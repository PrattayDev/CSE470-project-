<?php

namespace Tests\Feature;

use App\Models\DefenseSchedule;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DefenseScheduleTest extends TestCase
{
    use RefreshDatabase;

    private int $userNumber = 0;

    public function test_coordinator_can_create_and_view_a_defense_schedule(): void
    {
        $coordinator = $this->createUser('coordinator');
        $supervisor = $this->createUser('supervisor');
        $team = Team::create(['group_name' => 'Defense Team']);

        $this->actingAs($coordinator)
            ->post(route('defenses.store'), $this->scheduleInput($team, [$supervisor]))
            ->assertRedirect(route('defenses.index'))
            ->assertSessionHas('success');

        $schedule = DefenseSchedule::with('panelMembers')->firstOrFail();
        $this->assertSame($team->id, $schedule->team_id);
        $this->assertSame([$supervisor->id], $schedule->panelMembers->pluck('id')->all());
        $this->assertDatabaseHas('defense_schedules', [
            'id' => $schedule->id,
            'room' => 'Room 101',
            'external_examiner_email' => 'examiner@example.test',
        ]);

        $this->actingAs($coordinator)
            ->get(route('defenses.index'))
            ->assertOk()
            ->assertSee('Defense Team')
            ->assertSee('Examiner One');
    }

    public function test_room_faculty_and_examiner_time_overlaps_are_rejected_but_adjacent_slots_are_allowed(): void
    {
        $coordinator = $this->createUser('coordinator');
        $firstPanelMember = $this->createUser('supervisor');
        $otherPanelMember = $this->createUser('coordinator');
        $firstTeam = Team::create(['group_name' => 'First Defense Team']);
        $secondTeam = Team::create(['group_name' => 'Second Defense Team']);

        $this->actingAs($coordinator)
            ->post(route('defenses.store'), $this->scheduleInput($firstTeam, [$firstPanelMember]))
            ->assertSessionHas('success');

        $this->actingAs($coordinator)
            ->post(route('defenses.store'), $this->scheduleInput($secondTeam, [$otherPanelMember], [
                'room' => 'room 101',
                'external_examiner_email' => 'different@example.test',
            ]))
            ->assertSessionHas('error');
        $this->actingAs($coordinator)
            ->post(route('defenses.store'), $this->scheduleInput($secondTeam, [$firstPanelMember], [
                'room' => 'Room 102',
                'external_examiner_email' => 'different@example.test',
            ]))
            ->assertSessionHas('error');
        $this->actingAs($coordinator)
            ->post(route('defenses.store'), $this->scheduleInput($secondTeam, [$otherPanelMember], [
                'room' => 'Room 102',
                'external_examiner_email' => 'EXAMINER@example.test',
            ]))
            ->assertSessionHas('error');

        $this->actingAs($coordinator)
            ->post(route('defenses.store'), $this->scheduleInput($secondTeam, [$firstPanelMember], [
                'start_time' => '10:30',
                'end_time' => '11:00',
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('defense_schedules', 2);
    }

    public function test_only_coordinators_can_save_schedules_and_panel_members_must_be_faculty(): void
    {
        $supervisor = $this->createUser('supervisor');
        $student = $this->createUser('student');
        $team = Team::create(['group_name' => 'Authorized Defense Team']);

        $this->actingAs($supervisor)
            ->post(route('defenses.store'), $this->scheduleInput($team, [$supervisor]))
            ->assertRedirect(route('consultations.index'));
        $this->actingAs($this->createUser('coordinator'))
            ->post(route('defenses.store'), $this->scheduleInput($team, [$student]))
            ->assertSessionHasErrors('panel_member_ids.0');

        $this->assertDatabaseCount('defense_schedules', 0);
    }

    private function scheduleInput(Team $team, array $panelMembers, array $overrides = []): array
    {
        return array_merge([
            'team_id' => $team->id,
            'defense_date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '10:30',
            'room' => 'Room 101',
            'panel_member_ids' => array_map(fn (User $user) => $user->id, $panelMembers),
            'external_examiner_name' => 'Examiner One',
            'external_examiner_email' => 'examiner@example.test',
        ], $overrides);
    }

    private function createUser(string $role): User
    {
        $number = ++$this->userNumber;

        return User::create([
            'student_or_faculty_id' => strtoupper($role) . '-DEF-' . $number,
            'name' => ucfirst($role) . ' ' . $number,
            'email' => $role . '-def-' . $number . '@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }
}
