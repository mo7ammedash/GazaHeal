<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'opportunities';
    protected $primaryKey = 'opportunity_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'provider_id',
        'title',
        'category',
        'description',
        'required_skills',
        'deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'required_skills' => 'array',
            'deadline' => 'date',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ProviderProfile::class, 'provider_id', 'provider_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'opportunity_id', 'opportunity_id');
    }
}