<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\orders;

trait Paginates
{
    /**
     * @param positive-int $page
     */
    public function page(int $page): void
    {
    }
}
