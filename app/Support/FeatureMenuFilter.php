<?php

namespace App\Support;

use ColorlibHQ\AdminLte\Menu\Filters\FilterInterface;

class FeatureMenuFilter implements FilterInterface
{
    public function transform(array $item): ?array
    {
        if (! isset($item['feature'])) {
            return $item;
        }

        foreach ((array) $item['feature'] as $feature) {
            if (! FeatureFlag::enabled((string) $feature)) {
                return null;
            }
        }

        return $item;
    }
}
