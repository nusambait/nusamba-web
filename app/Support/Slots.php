<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Support\Collection;

/** Read-only view of a section's (or repeater item's) editable values, used by the section partials. */
class Slots
{
    /** @param array<string, Collection<int, self>> $groups */
    public function __construct(
        private array $content = [],
        private array $groups = [],
        public int $template = 0,
    ) {}

    public function text(string $key): string
    {
        return (string) ($this->content[$key] ?? '');
    }

    public function img(string $key, ?string $fallback = null): string
    {
        return Media::resolveUrl($this->content[$key] ?? null) ?? ($fallback ? asset('assets/'.$fallback) : '');
    }

    public function alt(string $key, string $fallback = ''): string
    {
        return Media::resolveAlt($this->content[$key] ?? null) ?: $fallback;
    }

    public function href(string $key): string
    {
        $value = trim((string) ($this->content[$key] ?? ''));

        if ($value === '' || $value === '#') {
            return '#';
        }

        return str_starts_with($value, '/') ? url($value) : $value;
    }

    public function items(string $group): Collection
    {
        return $this->groups[$group] ?? collect();
    }

    public function bgStyle(): string
    {
        $url = Media::resolveUrl($this->content['bg'] ?? null);

        return $url ? 'background-image: url('.$url.')' : '';
    }

    /** Stylesheet overrides for backgrounds the original design sets in per-page CSS. */
    public function bgCss(array $fields): string
    {
        $css = '';

        foreach ($fields as $field) {
            if (($field['type'] ?? null) === 'bg' && ($url = Media::resolveUrl($this->content[$field['key']] ?? null))) {
                $css .= $field['selector'].'{background-image:url("'.$url.'")!important}';
            }
        }

        return $css;
    }
}
