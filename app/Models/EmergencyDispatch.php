<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmergencyDispatch extends Model
{
    protected $fillable = [
        'accident_report_id',
        'dispatched_by',
        'assigned_team_member_id',
        'status',
        'dispatched_at',
        'arrived_at',
        'resolved_at',
        'notes',
    ];

    protected $casts = [
        'dispatched_at' => 'datetime',
        'arrived_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function accidentReport(): BelongsTo
    {
        return $this->belongsTo(AccidentReport::class);
    }

    public function dispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }

    public function assignedTeamMember(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_team_member_id');
    }
}
