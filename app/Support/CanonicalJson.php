<?php

namespace App\Support;

/** JSON that is the same for the same content: MySQL returns object keys in its own order, so keys are sorted. */
final class CanonicalJson
{
    public static function of(array $value): string
    {
        $sort = function (mixed $value) use (&$sort): mixed {
            if (! is_array($value)) {
                return $value;
            }
            if (! array_is_list($value)) {
                ksort($value);
            }

            return array_map($sort, $value);
        };

        return (string) json_encode($sort(json_decode((string) json_encode($value), true)));
    }
}
