<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpecialistProfile extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'specialist_profiles';
    protected $primaryKey = 'specialist_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'specialty_type',
        'license_number',
        'credentials_doc_url',
        'bio',
        'verification_status',
        'verified_by',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'user_id');
    }

    public function availabilitySlots(): HasMany
    {
        return $this->hasMany(AvailabilitySlot::class, 'specialist_id', 'specialist_id');
    }

    public function counselingSessions(): HasMany
    {
        return $this->hasMany(CounselingSession::class, 'specialist_id', 'specialist_id');
    }

    public function recoveryPlansNotes(): HasMany
    {
        return $this->hasMany(RecoveryPlanNote::class, 'specialist_id', 'specialist_id');
    }
}