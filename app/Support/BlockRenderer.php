<?php

namespace App\Support;

use App\Models\Section;

class BlockRenderer
{
    public function viewFor(Section $section): string
    {
        $resolved = $section->blockVersion?->view;

        return is_string($resolved) && $resolved !== ''
            ? $resolved
            : $section->view;
    }

    public function isRenderable(Section $section): bool
    {
        $view = $this->viewFor($section);

        return view()->exists($view);
    }
}
