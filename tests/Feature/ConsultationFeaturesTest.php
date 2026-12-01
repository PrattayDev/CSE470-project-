<?php

namespace Tests\Feature;

use App\Models\ConsultationSlot;
use App\Models\MeetingMinute;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ConsultationFeaturesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_feature_7_slot_booking_and_feature_8_action_tracking(): void
    {
        $supervisor = User::findOrFail(5);
        $student = User::findOrFail(1);
        $slotDate = now()->addDays(4)->toDateString();

        $this->actingAs($supervisor)->post('/consultations/slots', [
            'slot_date' => $slotDate,
            'start_time' => '10:00',
            'end_time' => '10:30',
            'room_or_meet_link' => 'UB40501',
        ])->assertSessionHas('success');

        $slot = ConsultationSlot::where('slot_date', $slotDate)->firstOrFail();

        $this->actingAs($supervisor)->post('/consultations/slots', [
            'slot_date' => $slotDate,
            'start_time' => '10:15',
            'end_time' => '10:45',
            'room_or_meet_link' => 'UB40502',
        ])->assertSessionHas('error');

        $this->actingAs($student)->post("/consultations/slots/{$slot->id}/book", [
            'booked_by_team_id' => 1,
            'agenda' => 'Feature 7 and 8 review',
        ])->assertSessionHas('success');

        $this->actingAs($student)->post('/consultations/minutes', [
            'slot_id' => $slot->id,
            'team_id' => 1,
            'discussion_summary' => 'Minutes summary',
            'action_items' => "Item One; Item Two",
            'action_status' => 'pending',
        ])->assertSessionHas('success');

        $this->assertCount(2, MeetingMinute::where('slot_id', $slot->id)->get());

        $minute = MeetingMinute::where('slot_id', $slot->id)->firstOrFail();
        $this->actingAs($student)->post("/consultations/minutes/{$minute->id}/status", [
            'action_status' => 'resolved',
        ])->assertSessionHas('success');

        $this->assertSame('resolved', $minute->fresh()->action_status);
    }
}
