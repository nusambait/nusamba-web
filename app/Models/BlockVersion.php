<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockVersion extends Model
{
    protected $guarded = [];

    protected $casts = [
        'schema_json' => 'array',
        'defaults_json' => 'array',
        'is_current' => 'boolean',
        'published_at' => 'datetime',
        'security_metadata' => 'array',
    ];

    public function definition(): BelongsTo
    {
        return $this->belongsTo(BlockDefinition::class, 'block_definition_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
