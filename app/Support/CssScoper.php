<?php

namespace App\Support;

/**
 * Minimal CSS reader/writer for the exported page stylesheets.
 * They contain only plain rules and @media blocks, which is all this handles; anything else is kept verbatim.
 */
class CssScoper
{
    /** @return list<array{type: string, selector?: string, body?: string, prelude?: string, children?: array}> */
    public static function parse(string $css): array
    {
        $css = preg_replace('~/\*.*?\*/~s', '', $css);
        $nodes = [];
        $i = 0;
        $length = strlen($css);

        while ($i < $length) {
            $open = strpos($css, '{', $i);

            if ($open === false) {
                break;
            }

            $prelude = trim(substr($css, $i, $open - $i));
            $depth = 1;
            $j = $open + 1;

            while ($j < $length && $depth > 0) {
                $depth += $css[$j] === '{' ? 1 : ($css[$j] === '}' ? -1 : 0);
                $j++;
            }

            $body = substr($css, $open + 1, $j - $open - 2);
            $nodes[] = str_starts_with($prelude, '@media')
                ? ['type' => 'media', 'prelude' => $prelude, 'children' => static::parse($body)]
                : ['type' => str_starts_with($prelude, '@') ? 'raw' : 'rule', 'selector' => $prelude, 'body' => trim($body)];
            $i = $j;
        }

        return $nodes;
    }

    /**
     * Rewrites the stylesheet. $scope gets one selector part and returns the part to write (possibly scoped),
     * or null to leave the part out. Rules whose parts are all left out disappear; so do empty @media blocks.
     */
    public static function write(array $nodes, callable $scope, string $indent = ''): string
    {
        $out = '';

        foreach ($nodes as $node) {
            if ($node['type'] === 'media') {
                $inner = static::write($node['children'], $scope, $indent.'  ');
                $out .= $inner === '' ? '' : $indent.$node['prelude']." {\n".$inner.$indent."}\n";
            } elseif ($node['type'] === 'raw') {
                $out .= $indent.$node['selector'].' {'.$node['body']."}\n";
            } else {
                $parts = array_values(array_filter(array_map($scope, static::splitList($node['selector'])), fn ($p) => $p !== null));
                $out .= $parts === [] ? '' : $indent.implode(', ', $parts).' {'.$node['body']."}\n";
            }
        }

        return $out;
    }

    /** Splits "a, b:is(c, d)" at top-level commas only. @return list<string> */
    public static function splitList(string $selector): array
    {
        $parts = [];
        $depth = 0;
        $current = '';

        foreach (str_split($selector) as $char) {
            $depth += in_array($char, ['(', '['], true) ? 1 : (in_array($char, [')', ']'], true) ? -1 : 0);

            if ($char === ',' && $depth === 0) {
                $parts[] = trim($current);
                $current = '';
            } else {
                $current .= $char;
            }
        }

        $parts[] = trim($current);

        return array_values(array_filter($parts, fn ($p) => $p !== ''));
    }

    /** Length of the first compound selector (up to the first top-level combinator). */
    public static function firstCompoundLength(string $part): int
    {
        $depth = 0;

        for ($i = 0, $n = strlen($part); $i < $n; $i++) {
            $char = $part[$i];
            $depth += in_array($char, ['(', '['], true) ? 1 : (in_array($char, [')', ']'], true) ? -1 : 0);

            if ($depth === 0 && (ctype_space($char) || in_array($char, ['>', '+', '~'], true))) {
                return $i;
            }
        }

        return strlen($part);
    }

    /** Class names written at the top level of a compound (not inside :not(), :has(), […]). @return list<string> */
    public static function classesOf(string $compound): array
    {
        $top = '';
        $depth = 0;

        foreach (str_split($compound) as $char) {
            $depth += in_array($char, ['(', '['], true) ? 1 : 0;
            $top .= $depth === 0 ? $char : ' ';
            $depth -= in_array($char, [')', ']'], true) ? 1 : 0;
        }

        preg_match_all('/\.(-?[_a-zA-Z][\w-]*)/', $top, $m);

        return array_values(array_unique($m[1]));
    }

    /** Adds a zero-specificity condition to the first compound, before any pseudo-element. */
    public static function scopePart(string $part, array $keys): string
    {
        $length = static::firstCompoundLength($part);
        $compound = substr($part, 0, $length);
        $insert = $length;

        if (preg_match('/::|:(before|after|first-line|first-letter)\b/', $compound, $m, PREG_OFFSET_CAPTURE)) {
            $insert = $m[0][1];
        }

        $conditions = [];
        foreach ($keys as $key) {
            $conditions[] = '[data-style="'.$key.'"]';
            $conditions[] = '[data-style="'.$key.'"] *';
        }

        return substr($part, 0, $insert).':where('.implode(', ', $conditions).')'.substr($part, $insert);
    }
}
