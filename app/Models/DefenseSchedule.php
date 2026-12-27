<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DefenseSchedule extends Model
{
    protected $fillable = [
        'team_id',
        'defense_date',
        'start_time',
        'end_time',
        'room',
        'external_examiner_name',
        'external_examiner_email',
        'created_by_id',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function panelMembers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'defense_schedule_panel_members',
            'defense_schedule_id',
            'faculty_user_id'
        )->orderBy('name');
    }
}
