<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'applications';
    protected $primaryKey = 'application_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'applied_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'opportunity_id',
        'citizen_id',
        'match_score',
        'cover_note',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'match_score' => 'decimal:2',
            'applied_at' => 'datetime',
        ];
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class, 'opportunity_id', 'opportunity_id');
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'citizen_id', 'user_id');
    }
}