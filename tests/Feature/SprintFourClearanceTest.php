<?php

namespace Tests\Feature;

use App\Models\ClearanceCertificate;
use App\Models\DocumentSubmission;
use App\Models\EquipmentRequisition;
use App\Models\LabEquipment;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SprintFourClearanceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_f19_clearance_blocks_unreturned_items_and_generates_printable_certificate_when_eligible(): void
    {
        $student = User::findOrFail(4); // Siddique
        $labAdmin = User::findOrFail(6);

        $team = Team::create([
            'group_name' => 'Clearance Test Team F19',
            'section' => '09',
            'leader_id' => $student->id,
            'status' => 'supervised',
        ]);
        TeamMember::create(['team_id' => $team->id, 'student_id' => $student->id]);

        // Create an unreturned requisition on the team -> clearance must be blocked
        $eq = LabEquipment::firstOrFail();
        $req = EquipmentRequisition::create([
            'team_id' => $team->id,
            'equipment_id' => $eq->id,
            'requested_by' => $student->id,
            'quantity' => 1,
            'issue_date' => '2026-12-01',
            'due_date' => '2026-12-08',
            'status' => 'issued',
            'calculated_fine_bdt' => 0.00,
        ]);

        $this->actingAs($labAdmin)
            ->post('/clearance/generate', ['team_id' => $team->id])
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('clearance_certificates', ['team_id' => $team->id]);

        // Mark item returned with 0 fine and ensure an approved SRS exists
        $req->update(['status' => 'returned', 'returned_date' => '2026-12-07', 'calculated_fine_bdt' => 0.00]);
        DocumentSubmission::create([
            'team_id' => $team->id,
            'submitted_by' => $student->id,
            'document_type' => 'SRS',
            'version_tag' => 'v1.0',
            'file_path_or_drive_url' => 'https://docs.google.com/document/d/srs-test',
            'changelog_notes' => 'Approved SRS',
            'faculty_review_status' => 'approved',
        ]);

        DocumentSubmission::create([
            'team_id' => $team->id,
            'submitted_by' => $student->id,
            'document_type' => 'Final_Report',
            'version_tag' => 'v1.0',
            'file_path_or_drive_url' => 'https://docs.google.com/document/d/final-test',
            'changelog_notes' => 'Approved final report',
            'faculty_review_status' => 'approved',
        ]);
        foreach (range(1, 4) as $n) {
            \App\Models\Sprint::create([
                'team_id' => $team->id,
                'sprint_number' => $n,
                'sprint_goal' => "Sprint {$n}",
                'start_date' => '2026-11-01',
                'end_date' => '2026-11-08',
                'status' => 'reviewed',
            ]);
        }

        // Student cannot generate clearance certificate
        $this->actingAs($student)
            ->post('/clearance/generate', ['team_id' => $team->id])
            ->assertSessionHas('error');

        // Lab Admin generates clearance certificate -> team becomes cleared
        $this->actingAs($labAdmin)
            ->post('/clearance/generate', ['team_id' => $team->id])
            ->assertSessionHas('success');

        $cert = ClearanceCertificate::where('team_id', $team->id)->firstOrFail();
        $this->assertSame('cleared', $team->fresh()->status);

        // Outsider student is blocked from viewing printable certificate (403)
        $outsider = User::create([
            'student_or_faculty_id' => '23994001',
            'name' => 'Outsider Clearance Student',
            'email' => 'outsider.f19@g.bracu.ac.bd',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'department' => 'CSE',
            'section' => '09',
        ]);
        $otherTeam = Team::create([
            'group_name' => 'Other Team F19',
            'section' => '09',
            'leader_id' => $outsider->id,
            'status' => 'locked',
        ]);
        TeamMember::create(['team_id' => $otherTeam->id, 'student_id' => $outsider->id]);

        $this->actingAs($outsider)
            ->get("/clearance/{$cert->id}/print")
            ->assertStatus(403);

        // Team 1 member and Lab Admin can view printable certificate
        $this->actingAs($student)
            ->get("/clearance/{$cert->id}/print")
            ->assertStatus(200)
            ->assertSee($cert->certificate_serial);

        $this->actingAs($labAdmin)
            ->get("/clearance/{$cert->id}/print")
            ->assertStatus(200);
    }
}
