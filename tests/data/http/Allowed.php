<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\http;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\orders\Order;

final class Allowed
{
    /**
     * @param array $plain
     * @param mixed[] $mixedValues
     * @param array<mixed> $mixedArray
     * @param array<array-key, mixed> $anyKey
     * @param int|null $nullable
     * @param Order $order
     * @param mixed $anything
     */
    public function same(array $plain, array $mixedValues, array $mixedArray, array $anyKey, ?int $nullable, Order $order, mixed $anything): void
    {
    }

    public function noTags(array $ids, $untyped): void
    {
    }

    /**
     * @param int|string $wider
     */
    public function wider(int $wider): void
    {
    }

    /**
     * @template T
     * @template TOrder of Order
     * @param T $value
     * @param TOrder $order
     */
    public function generic($value, Order $order): void
    {
    }

    /**
     * @param list<int> $ids
     */
    protected function protectedMethod(array $ids): void
    {
    }

    /**
     * @param list<int> $ids
     */
    private function privateMethod(array $ids): void
    {
    }
}

interface HandlesOrders
{
    /**
     * @param list<int> $ids
     */
    public function handle(array $ids): void;
}

enum Status: string
{
    case Open = 'open';

    /**
     * @param non-empty-string $label
     */
    public static function label(string $label): self
    {
        return self::Open;
    }
}
