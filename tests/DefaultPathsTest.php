<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * The rule as rules.neon builds it, with its default empty paths
 *
 * @extends RuleTestCase<NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule>
 */
class DefaultPathsTest extends RuleTestCase
{
    public function test_nothing_is_reported_until_the_paths_name_a_directory(): void
    {
        $this->analyse([__DIR__ . '/data/http/OrderController.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule::class);
    }
}
