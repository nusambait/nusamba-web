<?php

namespace App\Filament\Concerns;

use Illuminate\Support\Facades\Gate;

/** For admin pages without a model (resources follow their policy): admins only. */
trait AdminOnly
{
    public static function canAccess(array $parameters = []): bool
    {
        return Gate::allows('manage-system');
    }
}
