<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditModerationLog extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'audit_moderation_logs';
    protected $primaryKey = 'log_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'logged_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'admin_id',
        'target_entity_type',
        'target_entity_id',
        'action_taken',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'logged_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id', 'user_id');
    }
}