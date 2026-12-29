<?php

namespace App\Support;

use App\Filament\Concerns\SectionForm;
use App\Models\BlockVersion;
use App\Models\Media;
use App\Models\Section;
use Illuminate\Support\Facades\Log;

/**
 * Renders the published version of a developer block. Templates are never compiled: placeholders get escaped values,
 * then the result is sanitized again. Cached HTML holds host-less paths only, see Media::map().
 */
class CustomBlockRenderer
{
    public const PLACEHOLDER = '/\[\[\s*([a-z][a-z0-9_]*)(\.alt)?\s*\]\]/';

    public function __construct(private CustomBlockSanitizer $sanitizer) {}

    /**
     * $preview: a version of this block to show instead of the published one, for the admin-only preview.
     *
     * @return array{class: string, html: string, css: string}|null
     */
    public function render(Section $section, ?BlockVersion $preview = null): ?array
    {
        $definition = $section->blockDefinition;

        if ($preview) {
            $version = $definition?->is_custom && $preview->block_definition_id === $definition->id ? $preview : null;
        } else {
            $version = $definition?->is_custom ? $definition->currentVersion : null;
            $version = $version?->status === 'published' ? $version : null;
        }

        if (! $version) {
            return null;
        }

        $class = CustomBlockSanitizer::rootClass($definition->key);
        $filled = $this->fill((string) $version->template_html, $version->schema_json['fields'] ?? [], $section->content ?? [], $version->defaults_json ?? []);
        $template = (string) $version->template_css;

        return [
            'class' => $class,
            'html' => Cms::remember('xb.html.'.md5($filled), fn () => $this->sanitizer->html($filled)),
            'css' => Cms::remember('xb.css.'.md5($class.'|'.$template), function () use ($template, $class, $definition) {
                $errors = $this->sanitizer->cssErrors($template);

                if ($errors !== []) {
                    // Published CSS is checked first; this only guards rows changed some other way.
                    Log::warning('Developer block CSS refused at render time', ['block' => $definition->key, 'errors' => $errors]);

                    return '';
                }

                return $this->sanitizer->scopeCss($template, $class);
            }),
        ];
    }

    /** Replaces each [[key]] (and [[i1.alt]]) with the escaped value of that field. Unknown keys become empty. */
    public function fill(string $template, array $fields, array $content, array $defaults = []): string
    {
        $types = array_column($fields, 'type', 'key');

        return (string) preg_replace_callback(self::PLACEHOLDER, function (array $m) use ($types, $content, $defaults) {
            $key = $m[1];

            if (! isset($types[$key])) {
                return '';
            }

            $value = array_key_exists($key, $content) ? $content[$key] : ($defaults[$key] ?? '');

            if (($m[2] ?? '') === '.alt') {
                return $types[$key] === 'image' ? e(Media::resolveAlt($value) ?? '') : '';
            }

            return match ($types[$key]) {
                'image' => e((string) parse_url((string) Media::resolveUrl($value), PHP_URL_PATH)),
                'link' => e($this->safeLink((string) $value)),
                'rich' => SectionForm::cleanRich((string) $value),
                default => nl2br(e((string) $value), false),
            };
        }, $template);
    }

    private function safeLink(string $value): string
    {
        $value = trim($value);

        if ($value === '' || str_starts_with($value, '//')) {
            return '#';
        }

        if (str_starts_with($value, '/') || str_starts_with($value, '#')) {
            return $value;
        }

        return in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['http', 'https', 'mailto', 'tel'], true) ? $value : '#';
    }
}
