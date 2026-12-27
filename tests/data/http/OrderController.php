<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\http;

final readonly class OrderController
{
    /**
     * @param list<int> $ids
     */
    public function show(array $ids): string
    {
        return implode(',', $ids);
    }
}
