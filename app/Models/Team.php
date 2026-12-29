<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'group_name', 'section', 'leader_id', 'supervisor_id',
        'status', 'preferred_stack', 'domain_interest'
    ];

    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function canBeManagedBy(User $user): bool
    {
        return $user->role === 'coordinator'
            || ($user->role === 'supervisor' && (int) $this->supervisor_id === (int) $user->id);
    }

    public function members()
    {
        return $this->hasMany(TeamMember::class, 'team_id');
    }

    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'team_id');
    }

    public function invitations()
    {
        return $this->hasMany(TeamInvitation::class, 'team_id');
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'team_id');
    }

    public function sprints()
    {
        return $this->hasMany(Sprint::class, 'team_id');
    }

    public function requisitions()
    {
        return $this->hasMany(EquipmentRequisition::class, 'team_id');
    }

    public function documents()
    {
        return $this->hasMany(DocumentSubmission::class, 'team_id');
    }

    public function peerEvaluations()
    {
        return $this->hasMany(PeerEvaluation::class);
    }

    public function defenseSchedules()
    {
        return $this->hasMany(DefenseSchedule::class);
    }

    public function rubricEvaluations()
    {
        return $this->hasMany(RubricEvaluation::class);
    }
}
