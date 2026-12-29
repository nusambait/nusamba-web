<?php

namespace Database\Seeders;

use App\Support\BlockRegistry;
use Illuminate\Database\Seeder;

class BlockRegistrySeeder extends Seeder
{
    public function run(BlockRegistry $registry): void
    {
        $registry->syncExistingSections();
        $registry->syncGeneralBlocks();
    }
}
