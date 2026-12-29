<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use App\Support\Cms;
use Illuminate\Support\Facades\Auth;

trait TracksCmsChanges
{
    protected static function bootTracksCmsChanges(): void
    {
        static::saved(function ($model) {
            Cms::bust();
            static::logActivity($model, $model->wasRecentlyCreated ? 'membuat' : 'memperbarui');
        });

        static::deleted(function ($model) {
            Cms::bust();
            static::logActivity($model, 'menghapus');
        });
    }

    private static function logActivity($model, string $action): void
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'subject_type' => class_basename($model),
                'subject_id' => $model->getKey(),
                'subject_label' => $model->title ?? $model->name ?? $model->label ?? null,
            ]);
        }
    }
}
