<?php

namespace Tests\Feature;

use App\Models\EquipmentRequisition;
use App\Models\LabEquipment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SprintThreeInventoryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_f12_only_lab_admin_or_coordinator_can_manage_hardware_inventory(): void
    {
        $student = User::findOrFail(4); // Siddique
        $labAdmin = User::findOrFail(6);

        $this->actingAs($student)
            ->post('/inventory/equipment', [
                'asset_code' => 'BRACU-TEST-01',
                'equipment_name' => 'STM32 Nucleo Board',
                'category' => 'Embedded Systems',
                'total_quantity' => 3,
                'daily_late_fine_bdt' => 50,
                'condition_status' => 'excellent',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('lab_equipments', ['asset_code' => 'BRACU-TEST-01']);

        $this->actingAs($labAdmin)
            ->post('/inventory/equipment', [
                'asset_code' => 'BRACU-TEST-01',
                'equipment_name' => 'STM32 Nucleo Board',
                'category' => 'Embedded Systems',
                'total_quantity' => 3,
                'daily_late_fine_bdt' => 50,
                'condition_status' => 'excellent',
            ])
            ->assertSessionHas('success');

        $equipment = LabEquipment::where('asset_code', 'BRACU-TEST-01')->firstOrFail();
        $this->assertSame(3, (int) $equipment->available_quantity);

        $this->actingAs($labAdmin)
            ->post("/inventory/equipment/{$equipment->id}/update", [
                'total_quantity' => 4,
                'available_quantity' => 4,
                'daily_late_fine_bdt' => 60,
                'condition_status' => 'good',
            ])
            ->assertSessionHas('success');

        $this->assertSame(4, (int) $equipment->fresh()->available_quantity);
    }

    public function test_f13_requisition_issue_late_return_penalty_and_fine_settlement(): void
    {
        $student = User::findOrFail(4); // Siddique (Team 1 member)
        $labAdmin = User::findOrFail(6);

        $this->actingAs($labAdmin)
            ->post('/inventory/equipment', [
                'asset_code' => 'BRACU-UNIT-77',
                'equipment_name' => 'FPGA Dev Board',
                'category' => 'Hardware',
                'total_quantity' => 2,
                'daily_late_fine_bdt' => 50,
                'condition_status' => 'excellent',
            ])
            ->assertSessionHas('success');

        $eq = LabEquipment::where('asset_code', 'BRACU-UNIT-77')->firstOrFail();

        $this->actingAs($student)
            ->post('/inventory/requisition', [
                'team_id' => 1,
                'equipment_id' => $eq->id,
                'quantity' => 1,
                'issue_date' => '2026-11-01',
                'due_date' => '2026-11-05',
            ])
            ->assertSessionHas('success');

        $req = EquipmentRequisition::where('equipment_id', $eq->id)->firstOrFail();
        $this->assertSame('requested', $req->status);
        $this->assertSame(2, (int) $eq->fresh()->available_quantity);

        // Approve & Issue decrements stock
        $this->actingAs($labAdmin)
            ->post("/inventory/requisition/{$req->id}/approve")
            ->assertSessionHas('success');

        $this->assertSame('issued', $req->fresh()->status);
        $this->assertSame(1, (int) $eq->fresh()->available_quantity);

        // Return 2 days late -> 2 * 50 * 1 = 100.00 BDT fine, stock restored to 2
        $this->actingAs($labAdmin)
            ->post("/inventory/requisition/{$req->id}/return", [
                'returned_date' => '2026-11-07',
            ])
            ->assertSessionHas('success');

        $req->refresh();
        $this->assertSame('returned', $req->status);
        $this->assertSame('100.00', number_format((float) $req->calculated_fine_bdt, 2, '.', ''));
        $this->assertSame(2, (int) $eq->fresh()->available_quantity);

        // Returning a second time is rejected and does not increment stock above 2
        $this->actingAs($labAdmin)
            ->post("/inventory/requisition/{$req->id}/return", [
                'returned_date' => '2026-11-07',
            ])
            ->assertSessionHas('error');
        $this->assertSame(2, (int) $eq->fresh()->available_quantity);

        // Settle fine clears calculated_fine_bdt to 0.00
        $this->actingAs($labAdmin)
            ->post("/inventory/requisition/{$req->id}/pay-fine")
            ->assertSessionHas('success');
        $this->assertSame('0.00', number_format((float) $req->fresh()->calculated_fine_bdt, 2, '.', ''));
    }
}
