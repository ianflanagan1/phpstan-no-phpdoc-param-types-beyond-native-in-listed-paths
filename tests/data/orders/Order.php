<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\orders;

final readonly class Order
{
    private function __construct(public int $id)
    {
    }

    public static function of(int $id): self
    {
        return new self($id);
    }
}
