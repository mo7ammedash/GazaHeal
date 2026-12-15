<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecoveryPlanNote extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'recovery_plans_notes';
    protected $primaryKey = 'note_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'profile_id',
        'specialist_id',
        'session_id',
        'action_goals',
        'clinical_notes',
        'progress_status',
    ];

    protected function casts(): array
    {
        return [
            'clinical_notes' => 'encrypted',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(RecoveryProfile::class, 'profile_id', 'profile_id');
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(SpecialistProfile::class, 'specialist_id', 'specialist_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CounselingSession::class, 'session_id', 'session_id');
    }
}