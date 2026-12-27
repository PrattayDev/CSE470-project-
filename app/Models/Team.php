<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['group_name'];

    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'team_id');
    }

    public function peerEvaluations()
    {
        return $this->hasMany(PeerEvaluation::class);
    }

    public function defenseSchedules()
    {
        return $this->hasMany(DefenseSchedule::class);
    }
}
