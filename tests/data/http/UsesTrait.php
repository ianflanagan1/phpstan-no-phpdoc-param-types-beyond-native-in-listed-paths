<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\http;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests\data\orders\Paginates;

final readonly class UsesTrait
{
    use Paginates;
}
