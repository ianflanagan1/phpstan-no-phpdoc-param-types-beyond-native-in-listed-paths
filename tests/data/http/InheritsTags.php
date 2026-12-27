<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\http;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\orders\ShowsOrders;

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
