<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\http;

return new class () {
    /**
     * @param list<int> $ids
     */
    public function show(array $ids): void
    {
    }
};
