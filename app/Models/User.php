<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'student_or_faculty_id',
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = ['password'];

    public function peerEvaluationsSubmitted()
    {
        return $this->hasMany(PeerEvaluation::class, 'evaluator_id');
    }

    public function peerEvaluationsReceived()
    {
        return $this->hasMany(PeerEvaluation::class, 'evaluatee_id');
    }

    public function defensePanelSchedules()
    {
        return $this->belongsToMany(
            DefenseSchedule::class,
            'defense_schedule_panel_members',
            'faculty_user_id',
            'defense_schedule_id'
        );
    }
}
