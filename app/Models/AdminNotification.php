<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminNotification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'event_key',
        'entity_type',
        'entity_id',
        'priority',
        'requires_acknowledgement',
        'title',
        'message',
        'data',
        'read_at',
        'acknowledged_at',
        'acknowledged_by',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'requires_acknowledgement' => 'boolean',
            'read_at' => 'datetime',
            'acknowledged_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function acknowledgedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function scopeUnacknowledged(Builder $query): Builder
    {
        return $query->where('requires_acknowledgement', true)->whereNull('acknowledged_at');
    }
}
