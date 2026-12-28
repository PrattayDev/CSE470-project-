<?php

namespace Tests\Feature;

use App\Models\Sprint;
use App\Models\SprintTask;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SprintTwoFeatureSixTest extends TestCase
{
    use DatabaseTransactions;

    public function test_f6_task_status_update_enforces_assignee_and_recalculates_attainment(): void
    {
        $student1 = User::findOrFail(1);
        $student2 = User::findOrFail(2);

        $this->actingAs($student1)
            ->post('/sprints', [
                'team_id' => 1,
                'sprint_number' => 4,
                'sprint_goal' => 'Sprint 4 Attainment & Review Verification',
                'start_date' => '2026-11-20',
                'end_date' => '2026-11-27',
            ])
            ->assertSessionHas('success');

        $sprint = Sprint::where('team_id', 1)->where('sprint_number', 4)->firstOrFail();

        $this->actingAs($student1)->post('/sprints/tasks', [
            'sprint_id' => $sprint->id,
            'assigned_to' => $student1->id,
            'feature_number' => 5,
            'feature_title' => 'Sprint Planning',
            'task_description' => 'Task A',
            'status' => 'completed',
        ])->assertSessionHas('success');

        $this->actingAs($student1)->post('/sprints/tasks', [
            'sprint_id' => $sprint->id,
            'assigned_to' => $student2->id,
            'feature_number' => 6,
            'feature_title' => 'Sprint Attainment Review',
            'task_description' => 'Task B',
            'status' => 'todo',
        ])->assertSessionHas('success');

        $this->assertSame(50, (int) $sprint->fresh()->attainment_percentage);

        $taskB = SprintTask::where('sprint_id', $sprint->id)->where('feature_number', 6)->firstOrFail();

        // F6 Access Control: Teammate (student1) cannot update a task assigned to student2
        $this->actingAs($student1)
            ->post("/sprints/tasks/{$taskB->id}/status", [
                'status' => 'completed',
                'git_commit_hash' => 'unauth99',
            ])
            ->assertSessionHas('error');

        $this->assertSame('todo', $taskB->fresh()->status);
        $this->assertSame(50, (int) $sprint->fresh()->attainment_percentage);

        // Assigned student (student2) updates their own task -> recalculates attainment to 100%
        $this->actingAs($student2)
            ->post("/sprints/tasks/{$taskB->id}/status", [
                'status' => 'completed',
                'git_commit_hash' => '99aabb1',
            ])
            ->assertSessionHas('success');

        $this->assertSame('completed', $taskB->fresh()->status);
        $this->assertSame('99aabb1', $taskB->fresh()->git_commit_hash);
        $this->assertSame(100, (int) $sprint->fresh()->attainment_percentage);
    }

    public function test_f6_friday_attainment_review_restricts_supervisor_remarks_and_reviewed_status_to_faculty(): void
    {
        $student4 = User::findOrFail(4); // Siddique
        $supervisor = User::findOrFail(5);

        $sprint = Sprint::create([
            'team_id' => 1,
            'sprint_number' => 3,
            'sprint_goal' => 'Feature 6 Friday Review Workflow',
            'start_date' => '2026-11-14',
            'end_date' => '2026-11-20',
            'status' => 'in_progress',
            'attainment_percentage' => 0,
        ]);

        // Student cannot forge reviewed status or supervisor_remarks
        $this->actingAs($student4)
            ->post("/sprints/{$sprint->id}/attainment", [
                'attainment_summary' => 'Completed attainment auto-recalculation and review form.',
                'blockers_reported' => 'None',
                'github_pr_or_commit_url' => 'https://github.com/PrattayDev/CSE470-project-/tree/siddique-sprint2',
                'demo_video_url' => 'https://example.com/demo-f6',
                'supervisor_remarks' => 'Spoofed approval',
                'status' => 'reviewed',
            ])
            ->assertSessionHas('success');

        $sprint->refresh();
        $this->assertSame('submitted', $sprint->status);
        $this->assertNull($sprint->supervisor_remarks);

        // Supervisor can mark reviewed with remarks
        $this->actingAs($supervisor)
            ->post("/sprints/{$sprint->id}/attainment", [
                'attainment_summary' => 'Completed attainment auto-recalculation and review form.',
                'blockers_reported' => 'None',
                'github_pr_or_commit_url' => 'https://github.com/PrattayDev/CSE470-project-/tree/siddique-sprint2',
                'supervisor_remarks' => 'Verified Friday attainment report.',
                'status' => 'reviewed',
            ])
            ->assertSessionHas('success');

        $sprint->refresh();
        $this->assertSame('reviewed', $sprint->status);
        $this->assertSame('Verified Friday attainment report.', $sprint->supervisor_remarks);
    }
}
