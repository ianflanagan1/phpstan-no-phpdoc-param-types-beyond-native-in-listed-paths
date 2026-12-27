<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\http;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInListedPaths\Tests\data\orders\Paginates;

final readonly class UsesTrait
{
    use Paginates;
}
