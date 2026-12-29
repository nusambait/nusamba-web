<?php

namespace App\Console\Commands;

use App\Support\BlockRegistry;
use Illuminate\Console\Command;

/** Writes the general blocks defined in App\Support\GeneralBlocks into the Block Library. */
class SyncBlocks extends Command
{
    protected $signature = 'cms:sync-blocks';

    protected $description = 'Add or update the general blocks (category "Umum") in the Block Library';

    public function handle(BlockRegistry $registry): int
    {
        $this->info($registry->syncGeneralBlocks().' general blocks are in the Block Library.');

        return self::SUCCESS;
    }
}
