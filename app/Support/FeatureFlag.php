<?php

namespace App\Support;

class FeatureFlag
{
    public static function enabled(string $feature): bool
    {
        return (bool) config("features.{$feature}", false);
    }

    public static function all(): array
    {

        $flags = config('features', []);

        return array_map(fn (mixed $value): bool => (bool) $value, $flags);
    }
}
