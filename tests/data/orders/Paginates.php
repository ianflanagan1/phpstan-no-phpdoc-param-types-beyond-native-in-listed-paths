<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\orders;

trait Paginates
{
    /**
     * @param positive-int $page
     */
    public function page(int $page): void
    {
    }
}
