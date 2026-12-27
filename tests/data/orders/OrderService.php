<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\orders;

final readonly class OrderService
{
    /**
     * @param list<int> $ids
     */
    public function cancel(array $ids): void
    {
    }
}
