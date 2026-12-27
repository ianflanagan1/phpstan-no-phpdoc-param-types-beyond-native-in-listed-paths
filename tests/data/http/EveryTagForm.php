<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\http;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\orders\Order;

final readonly class EveryTagForm
{
    /**
     * @param list<int> $ids the orders to cancel
     */
    public function __construct(
        array $ids,
        /** @var non-empty-string */
        public string $reason,
        /** @phpstan-var positive-int $count */
        public int $count,
    ) {
    }

    /**
     * @phpstan-param positive-int $page
     */
    public static function list(int $page): void
    {
    }

    /**
     * @psalm-param non-empty-string $query
     */
    public function search(string $query): void
    {
    }

    /**
     * @param int $limit
     * @phpstan-param int<1, 100> $limit
     */
    public function page(int $limit): void
    {
    }

    /**
     * @param list<int>|null $ids
     */
    public function maybe(?array $ids): void
    {
    }

    /**
     * @param array<string, Order> $orders
     * @param non-empty-string $note
     */
    public function both(array $orders, string $note): void
    {
    }
}
