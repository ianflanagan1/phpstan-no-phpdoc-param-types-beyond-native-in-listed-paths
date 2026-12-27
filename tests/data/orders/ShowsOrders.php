<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\orders;

interface ShowsOrders
{
    /**
     * @param list<int> $ids
     * @param non-empty-string $format
     * @param positive-int $page
     */
    public function show(array $ids, $format, int $page): string;
}
