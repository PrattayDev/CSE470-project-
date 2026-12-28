<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingMinute extends Model
{
    protected $fillable = [
        'consultation_slot_id',
        'recorded_by_id',
        'summary',
        'minutes',
        'discussion_summary',
    ];

    public function consultationSlot()
    {
        return $this->belongsTo(ConsultationSlot::class, 'consultation_slot_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by_id');
    }

    public function actionItems()
    {
        return $this->hasMany(ActionItem::class, 'meeting_minute_id');
    }
}
