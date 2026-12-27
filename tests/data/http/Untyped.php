<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\http;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\orders\Order;

final readonly class Untyped
{
    /**
     * @param list<int> $ids
     * @param non-empty-string|null $name
     * @param Order $order
     * @param int|string $key
     */
    public function handle($ids, $name, $order, $key): void
    {
    }
}
