<?php

namespace App\Filament\Concerns;

/** For create pages of models with HasRevisions: the first save is the first version. */
trait StartsHistory
{
    protected function afterCreate(): void
    {
        $this->getRecord()->recordRevision();
    }
}
