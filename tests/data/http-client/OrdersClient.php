<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\httpClient;

final readonly class OrdersClient
{
    /**
     * @param list<int> $ids
     */
    public function fetch(array $ids): void
    {
    }
}
