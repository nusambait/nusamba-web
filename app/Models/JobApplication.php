<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    protected $guarded = [];

    protected $casts = ['documents' => 'array', 'consent_at' => 'datetime', 'read_at' => 'datetime'];

    protected static function booted(): void
    {
        static::deleted(fn (self $a) => Storage::disk('local')->delete($a->documents ?? []));
    }

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }
}
