<?php

namespace App\Support;

use DOMDocument;

/**
 * Safety rules for developer-written HTML and CSS blocks; the HTML profile is "custom-block" in config/purifier.php.
 * CSS that can reach outside the block or load from elsewhere is refused; the rest is scoped to the block.
 */
class CustomBlockSanitizer
{
    public const MAX_HTML = 50_000;

    public const MAX_CSS = 30_000;

    public const FIELD_TYPES = ['text', 'rich', 'image', 'link'];

    /** Class on the element that holds the block's HTML; every CSS selector is scoped under it. */
    public static function rootClass(string $blockKey): string
    {
        return 'xb-'.trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($blockKey)), '-');
    }

    public function html(string $html): string
    {
        return (string) clean($html, 'custom-block');
    }

    /**
     * The cleaned HTML plus what cleaning took out, so nothing disappears without the developer seeing it.
     *
     * @return array{html: string, removed: list<string>}
     */
    public function htmlReport(string $html): array
    {
        $clean = $this->html($html);
        $before = $this->inventory($html);
        $after = $this->inventory($clean);
        $removed = [];

        foreach ($before as $name => $count) {
            if ($count > ($after[$name] ?? 0)) {
                $removed[] = $name;
            }
        }

        return ['html' => $clean, 'removed' => $removed];
    }

    /** @return list<string> problems in the HTML that saving must refuse (not cleaned away) */
    public function htmlErrors(string $html): array
    {
        return strlen($html) > self::MAX_HTML ? ['HTML lebih dari '.(self::MAX_HTML / 1000).' KB.'] : [];
    }

    /** @return list<string> */
    public function cssErrors(string $css): array
    {
        $errors = [];

        if (strlen($css) > self::MAX_CSS) {
            $errors[] = 'CSS lebih dari '.(self::MAX_CSS / 1000).' KB.';
        }

        if (str_contains($css, '<')) {
            $errors[] = 'Tanda "<" tidak boleh ada di CSS.';
        }

        if (str_contains($css, '\\')) {
            $errors[] = 'Garis miring terbalik (\\) tidak boleh ada di CSS.';
        }

        $plain = (string) preg_replace('~/\*.*?\*/~s', '', $css);

        if (str_contains($plain, '/*') || str_contains($plain, '*/')) {
            $errors[] = 'Ada komentar CSS yang tidak ditutup.';
        }

        if (substr_count($plain, '{') !== substr_count($plain, '}')) {
            $errors[] = 'Jumlah kurung { dan } tidak sama.';
        }

        preg_match_all('/@([a-zA-Z-]+)/', $plain, $atRules);
        foreach (array_unique(array_map('strtolower', $atRules[1])) as $rule) {
            if ($rule !== 'media') {
                $errors[] = "@{$rule} tidak diizinkan (hanya @media).";
            }
        }

        preg_match_all('/url\s*\(\s*([^)]*)\)/i', $plain, $urls);
        foreach ($urls[1] as $url) {
            $path = trim($url, " \t\n\r\"'");
            if (! preg_match('~^/(storage|assets)/[A-Za-z0-9._/-]+$~', $path) || str_contains($path, '..') || str_contains($path, '//')) {
                $errors[] = 'url() hanya boleh ke /storage/… atau /assets/… di situs ini: '.$path;
            }
        }

        if (preg_match('/url\s*\(/i', $plain) && count($urls[1]) !== preg_match_all('/url\s*\(/i', $plain)) {
            $errors[] = 'Ada url() yang tidak ditutup.';
        }

        $banned = [
            'image-set' => '/image-set\s*\(/i', 'cross-fade' => '/cross-fade\s*\(/i', 'element()' => '/(?<![\w-])element\s*\(/i',
            'expression()' => '/expression\s*\(/i', 'behavior' => '/(?<![\w-])behavior\s*:/i', '-moz-binding' => '/-moz-binding/i',
            'javascript:' => '/javascript\s*:/i', 'vbscript:' => '/vbscript\s*:/i',
        ];
        foreach ($banned as $word => $pattern) {
            if (preg_match($pattern, $plain)) {
                $errors[] = "\"{$word}\" tidak diizinkan di CSS.";
            }
        }

        if (preg_match('/position\s*:\s*fixed/i', $plain)) {
            $errors[] = 'position: fixed tidak diizinkan (blok tidak boleh menutupi halaman).';
        }

        if ($errors === []) {
            $this->checkNodes(CssScoper::parse($plain), $errors);
        }

        return array_values(array_unique($errors));
    }

    /**
     * Every selector put under the block's root class: "X" becomes ".root X", "&…" becomes ".root…".
     * Call only with CSS that cssErrors() accepted.
     */
    public function scopeCss(string $css, string $rootClass): string
    {
        if ($this->cssErrors($css) !== []) {
            throw new \InvalidArgumentException('CSS blok tidak lolos pemeriksaan.');
        }

        return CssScoper::write(CssScoper::parse($css), fn (string $part) => str_starts_with($part, '&')
            ? '.'.$rootClass.substr($part, 1)
            : '.'.$rootClass.' '.$part);
    }

    /**
     * @param  list<array{key?: mixed, label?: mixed, type?: mixed}>  $fields
     * @return list<string>
     */
    public function fieldErrors(array $fields): array
    {
        $errors = [];
        $keys = [];

        if (count($fields) > 20) {
            $errors[] = 'Paling banyak 20 isian.';
        }

        foreach ($fields as $i => $field) {
            $key = (string) ($field['key'] ?? '');
            $type = (string) ($field['type'] ?? '');
            $n = $i + 1;

            if (! in_array($type, self::FIELD_TYPES, true)) {
                $errors[] = "Isian {$n}: jenis \"{$type}\" tidak dikenal.";
            }

            if (! preg_match('/^[a-z][a-z0-9_]{0,30}$/', $key)) {
                $errors[] = "Isian {$n}: kunci \"{$key}\" hanya boleh huruf kecil, angka dan garis bawah, diawali huruf.";
            }

            // Media usage (App\Support\MediaUsageMap) only counts keys like i1, i2.
            if (($type === 'image') !== (bool) preg_match('/^i\d+$/', $key)) {
                $errors[] = "Isian {$n}: kunci i1, i2, … khusus untuk gambar, dan gambar harus memakai kunci itu.";
            }

            if (isset($keys[$key])) {
                $errors[] = "Isian {$n}: kunci \"{$key}\" dipakai dua kali.";
            }

            $keys[$key] = true;
        }

        return $errors;
    }

    /** @return list<string> [[name]] placeholders in the HTML that no field defines */
    public function unknownPlaceholders(string $html, array $fields): array
    {
        $known = array_column($fields, 'key');
        preg_match_all(CustomBlockRenderer::PLACEHOLDER, $html, $m);

        return array_values(array_unique(array_diff($m[1], $known)));
    }

    private function checkNodes(array $nodes, array &$errors): void
    {
        foreach ($nodes as $node) {
            if ($node['type'] === 'media') {
                if (! preg_match('/^@media[\sa-zA-Z0-9():,.-]*$/', $node['prelude'])) {
                    $errors[] = 'Kondisi @media tidak dikenali: '.$node['prelude'];
                }
                $this->checkNodes($node['children'], $errors);

                continue;
            }

            if ($node['type'] === 'raw') {
                $errors[] = 'Aturan tidak diizinkan: '.$node['selector'];

                continue;
            }

            if (str_contains($node['body'], '{') || str_contains($node['body'], '}')) {
                $errors[] = 'CSS bersarang (aturan di dalam aturan) tidak diizinkan: '.$node['selector'];
            }

            foreach (CssScoper::splitList($node['selector']) as $part) {
                if (str_contains($part, ';')
                    || preg_match('/(^|[\s>+~(,])(html|body)(?![\w-])|:root\b|:has\s*\(/i', $part)
                    || strpos($part, '&', 1) !== false) {
                    $errors[] = 'Selector tidak diizinkan: '.$part;
                }
            }
        }
    }

    /** Count of each element ("<tag>") and attribute ("tag attr") in an HTML fragment. @return array<string, int> */
    private function inventory(string $html): array
    {
        $doc = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>'.$html.'</body></html>', LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $counts = [];

        foreach (['head', 'body'] as $part) {
            foreach ($doc->getElementsByTagName($part)->item(0)?->getElementsByTagName('*') ?? [] as $element) {
                if ($part === 'head' && $element->nodeName === 'meta' && $element->getAttribute('charset') === 'utf-8') {
                    continue;
                }
                $counts['<'.$element->nodeName.'>'] = ($counts['<'.$element->nodeName.'>'] ?? 0) + 1;
                foreach ($element->attributes as $attribute) {
                    $name = $element->nodeName.' '.$attribute->nodeName;
                    $counts[$name] = ($counts[$name] ?? 0) + 1;
                }
            }
        }

        return $counts;
    }
}
