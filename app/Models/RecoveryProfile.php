<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecoveryProfile extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'recovery_profiles';
    protected $primaryKey = 'profile_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'priority_tracks',
        'needs_description',
        'skills_qualifications',
        'location_area',
        'data_sharing_consent',
    ];

    protected function casts(): array
    {
        return [
            'priority_tracks' => 'array',
            'needs_description' => 'encrypted',
            'skills_qualifications' => 'array',
            'data_sharing_consent' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function recoveryPlansNotes(): HasMany
    {
        return $this->hasMany(RecoveryPlanNote::class, 'profile_id', 'profile_id');
    }
}