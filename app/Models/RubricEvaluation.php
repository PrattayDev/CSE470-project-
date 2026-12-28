<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RubricEvaluation extends Model
{
    protected $fillable = [
        'team_id',
        'student_id',
        'evaluated_by',
        'srs_and_sprint_marks',
        'mvc_implementation_marks',
        'individual_viva_marks',
        'total_marks',
        'viva_remarks',
        'is_finalized',
    ];

    protected $casts = [
        'is_finalized' => 'boolean',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }
}
