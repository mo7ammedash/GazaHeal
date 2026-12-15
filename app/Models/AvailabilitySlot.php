<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AvailabilitySlot extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'availability_slots';
    protected $primaryKey = 'slot_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'specialist_id',
        'day_of_week',
        'slot_date',
        'start_time',
        'end_time',
        'session_mode',
        'is_booked',
    ];

    protected function casts(): array
    {
        return [
            'slot_date' => 'date',
            'is_booked' => 'boolean',
        ];
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(SpecialistProfile::class, 'specialist_id', 'specialist_id');
    }

    public function counselingSession(): HasOne
    {
        return $this->hasOne(CounselingSession::class, 'slot_id', 'slot_id');
    }
}