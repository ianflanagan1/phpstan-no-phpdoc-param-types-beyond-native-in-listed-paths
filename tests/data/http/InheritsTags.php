<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\http;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\orders\ShowsOrders;

final readonly class InheritsTags implements ShowsOrders
{
    /**
     * @param int $page
     */
    public function show(array $ids, $format, int $page): string
    {
        return '';
    }
}
