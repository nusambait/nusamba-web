<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Template;

class TemplateResolver
{
    public function layoutFor(Page $page): string
    {
        $template = $page->template_id
            ? Template::query()->find($page->template_id)
            : null;
        $layout = $template?->layout_view;

        return is_string($layout) && $layout !== ''
            ? $layout
            : 'layouts.app';
    }
}
