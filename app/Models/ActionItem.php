<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionItem extends Model
{
    protected $fillable = [
        'consultation_slot_id', 'meeting_minute_id', 'assigned_to_team_id',
        'created_by_id', 'title', 'action_item', 'description', 'due_date', 'status'
    ];

    public function consultationSlot()
    {
        return $this->belongsTo(ConsultationSlot::class);
    }

    public function meetingMinute()
    {
        return $this->belongsTo(MeetingMinute::class);
    }

    public function assignedTeam()
    {
        return $this->belongsTo(Team::class, 'assigned_to_team_id');
    }
}
