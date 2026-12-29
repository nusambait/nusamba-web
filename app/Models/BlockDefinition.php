<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BlockDefinition extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_custom' => 'boolean',
        'is_active' => 'boolean',
        'allows_custom_js' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function versions(): HasMany
    {
        return $this->hasMany(BlockVersion::class)->orderByDesc('created_at');
    }

    public function currentVersion(): HasOne
    {
        return $this->hasOne(BlockVersion::class)->where('is_current', true);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
