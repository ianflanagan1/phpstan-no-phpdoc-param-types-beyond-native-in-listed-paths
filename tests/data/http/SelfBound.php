<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\http;

/**
 * @template T
 */
interface Comparable
{
}

final class SelfBound
{
    /**
     * @template T of Comparable<T>
     * @param T $value
     */
    public function compare(Comparable $value): void
    {
    }
}
