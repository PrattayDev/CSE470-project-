<?php

namespace Tests\Feature;

use App\Models\ConsultationSlot;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MeetingMinutesAndActionItemsTest extends TestCase
{
    use RefreshDatabase;

    private int $userNumber = 0;

    public function test_supervisors_can_record_minutes_and_team_members_can_track_action_items(): void
    {
        $supervisor = $this->createUser('supervisor');
        $student = $this->createUser('student');
        $team = Team::create(['group_name' => 'Minutes Team']);
        TeamMember::create(['team_id' => $team->id, 'student_id' => $student->id]);
        $slot = $this->createBookedSlot($supervisor, $team);

        $this->actingAs($supervisor)
            ->post(route('consultations.minutes.store', $slot), ['summary' => 'Reviewed the current sprint.'])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('meeting_minutes', [
            'consultation_slot_id' => $slot->id,
            'recorded_by_id' => $supervisor->id,
            'discussion_summary' => 'Reviewed the current sprint.',
        ]);

        $this->actingAs($student)
            ->post(route('consultations.action-items.store', $slot), [
                'title' => 'Revise the presentation',
                'due_date' => now()->addDays(2)->toDateString(),
            ])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('action_items', [
            'consultation_slot_id' => $slot->id,
            'meeting_minute_id' => $slot->fresh()->meetingMinute->id,
            'title' => 'Revise the presentation',
            'status' => 'pending',
        ]);
    }

    public function test_nonparticipants_cannot_change_action_item_status_or_record_minutes(): void
    {
        $supervisor = $this->createUser('supervisor');
        $student = $this->createUser('student');
        $outsider = $this->createUser('student');
        $team = Team::create(['group_name' => 'Protected Minutes Team']);
        TeamMember::create(['team_id' => $team->id, 'student_id' => $student->id]);
        $slot = $this->createBookedSlot($supervisor, $team);
        $this->actingAs($student)
            ->post(route('consultations.action-items.store', $slot), ['title' => 'Update report'])
            ->assertSessionHas('success');
        $actionItem = $slot->fresh()->actionItems()->firstOrFail();

        $this->actingAs($outsider)
            ->patch(route('consultations.action-items.status', $actionItem), ['status' => 'resolved'])
            ->assertForbidden();
        $this->actingAs($outsider)
            ->post(route('consultations.minutes.store', $slot), ['summary' => 'Unauthorized minutes'])
            ->assertRedirect(route('consultations.index'))
            ->assertSessionHas('error');
        $this->actingAs($student)
            ->patch(route('consultations.action-items.status', $actionItem), ['status' => 'in_progress'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('action_items', [
            'id' => $actionItem->id,
            'status' => 'in_progress',
        ]);
    }

    private function createBookedSlot(User $supervisor, Team $team): ConsultationSlot
    {
        return ConsultationSlot::create([
            'supervisor_id' => $supervisor->id,
            'booked_by_team_id' => $team->id,
            'slot_date' => now()->addDays(2)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '10:30',
            'room_or_meet_link' => 'Room 203',
            'agenda' => 'Review the sprint',
            'status' => 'booked',
        ]);
    }

    private function createUser(string $role): User
    {
        $number = ++$this->userNumber;

        return User::create([
            'student_or_faculty_id' => strtoupper($role) . '-MIN-' . $number,
            'name' => ucfirst($role) . ' ' . $number,
            'email' => $role . '-min-' . $number . '@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }
}
