<?php

namespace Tests\Feature;

use App\Models\ConsultationSlot;
use App\Models\MeetingMinute;
use App\Models\RubricEvaluation;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AssignedFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_books_a_slot_with_an_agenda_and_overlapping_booking_is_rejected(): void
    {
        $supervisor = $this->createUser('supervisor');
        $studentA = $this->createUser('student');
        $studentB = $this->createUser('student');
        $teamA = $this->createTeam($supervisor, $studentA);
        $teamB = $this->createTeam($supervisor, $studentB);
        $date = now()->addDay()->toDateString();

        $this->actingAs($studentA)->get(route('dashboard'))->assertOk()
            ->assertSee('Slot Booking')
            ->assertSee('Rubric Viva Grading');

        $this->actingAs($supervisor)->post(route('consultations.slots.store'), [
            'slot_date' => $date,
            'start_time' => '10:00',
            'end_time' => '10:30',
            'room_or_meet_link' => 'Room A',
        ])->assertSessionHas('success');

        $slot = ConsultationSlot::firstOrFail();
        $overlap = ConsultationSlot::create([
            'supervisor_id' => $supervisor->id,
            'slot_date' => $date,
            'start_time' => '10:15',
            'end_time' => '10:45',
            'room_or_meet_link' => 'Room B',
            'status' => 'available',
        ]);

        $this->actingAs($studentA)->post(route('consultations.slots.book', $slot), [
            'booked_by_team_id' => $teamA->id,
            'agenda' => 'Review design progress',
        ])->assertSessionHas('success');

        $this->assertSame('Review design progress', $slot->fresh()->agenda);

        $this->actingAs($studentB)->post(route('consultations.slots.book', $overlap), [
            'booked_by_team_id' => $teamB->id,
            'agenda' => 'Discuss implementation',
        ])->assertSessionHas('error');

        $this->assertSame('available', $overlap->fresh()->status);
    }

    public function test_supervisor_records_minutes_and_team_members_can_track_action_status(): void
    {
        $supervisor = $this->createUser('supervisor');
        $student = $this->createUser('student');
        $team = $this->createTeam($supervisor, $student);
        $slot = ConsultationSlot::create([
            'supervisor_id' => $supervisor->id,
            'booked_by_team_id' => $team->id,
            'slot_date' => now()->subDay()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '10:30',
            'room_or_meet_link' => 'Google Meet',
            'agenda' => 'Discuss project scope',
            'status' => 'booked',
        ]);

        $this->actingAs($student)->post(route('consultations.minutes.store'), [
            'slot_id' => $slot->id,
            'discussion_summary' => 'Reviewed the project design and next steps.',
            'action_items' => "Update class diagram\nPrepare the next demo",
            'action_status' => 'pending',
        ])->assertRedirect(route('dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($supervisor)->post(route('consultations.minutes.store'), [
            'slot_id' => $slot->id,
            'discussion_summary' => 'Reviewed the project design and next steps.',
            'action_items' => "Update class diagram\nPrepare the next demo",
            'action_status' => 'pending',
            'assigned_to' => $student->id,
        ])->assertSessionHas('success');

        $minutes = MeetingMinute::where('slot_id', $slot->id)->orderBy('id')->get();
        $this->assertCount(2, $minutes);
        $this->assertSame('completed', $slot->fresh()->status);

        $this->actingAs($student)->post(route('consultations.minutes.status', $minutes[0]), [
            'action_status' => 'in_progress',
        ])->assertSessionHas('success');

        $this->assertSame('in_progress', $minutes[0]->fresh()->action_status);
        $this->assertSame('pending', $minutes[1]->fresh()->action_status);
        $this->actingAs($student)->get(route('consultations.index'))
            ->assertOk()
            ->assertSee('Reviewed the project design and next steps.')
            ->assertSee('Update class diagram');
    }

    public function test_rubric_total_updates_locks_and_is_only_visible_to_its_student(): void
    {
        $supervisor = $this->createUser('supervisor');
        $coordinator = $this->createUser('coordinator');
        $student = $this->createUser('student');
        $team = $this->createTeam($supervisor, $student);

        $otherStudent = $this->createUser('student');
        $otherTeam = $this->createTeam($supervisor, $otherStudent);
        $grade = [
            'team_id' => $team->id,
            'student_id' => $student->id,
            'srs_and_sprint_marks' => 1.5,
            'mvc_implementation_marks' => 2.5,
            'individual_viva_marks' => 8,
            'viva_remarks' => 'Clear viva response.',
        ];

        $this->actingAs($supervisor)->post(route('evaluations.rubric.store'), $grade)
            ->assertSessionHas('success');

        $rubric = RubricEvaluation::where('team_id', $team->id)->where('student_id', $student->id)->firstOrFail();
        $this->assertSame(12.0, (float) $rubric->total_marks);

        $grade['individual_viva_marks'] = 9;
        $this->actingAs($supervisor)->post(route('evaluations.rubric.store'), $grade)
            ->assertSessionHas('success');
        $this->assertSame(13.0, (float) $rubric->fresh()->total_marks);
        $this->assertSame(1, RubricEvaluation::where('team_id', $team->id)->where('student_id', $student->id)->count());

        $this->actingAs($coordinator)->post(route('evaluations.rubric.store'), [
            'team_id' => $otherTeam->id,
            'student_id' => $otherStudent->id,
            'srs_and_sprint_marks' => 2,
            'mvc_implementation_marks' => 3,
            'individual_viva_marks' => 10,
            'viva_remarks' => 'Private feedback for another student.',
        ])->assertSessionHas('success');

        $this->actingAs($coordinator)->post(route('evaluations.rubric.finalize', $rubric))
            ->assertSessionHas('success');
        $this->actingAs($supervisor)->post(route('evaluations.rubric.store'), $grade)
            ->assertSessionHas('error');

        $this->actingAs($student)->get(route('evaluations.index'))
            ->assertOk()
            ->assertSee('13 / 15.00')
            ->assertDontSee($otherStudent->name);
    }

    private function createUser(string $role): User
    {
        $id = strtoupper(Str::random(10));

        return User::create([
            'student_or_faculty_id' => $id,
            'name' => ucfirst($role) . ' ' . $id,
            'email' => strtolower($id) . '@example.test',
            'password' => bcrypt('password123'),
            'role' => $role,
            'section' => '09',
        ]);
    }

    private function createTeam(User $supervisor, User $student): Team
    {
        $team = Team::create([
            'group_name' => 'Team ' . $student->student_or_faculty_id,
            'section' => '09',
            'leader_id' => $student->id,
            'supervisor_id' => $supervisor->id,
        ]);
        TeamMember::create([
            'team_id' => $team->id,
            'student_id' => $student->id,
        ]);

        return $team;
    }
}
