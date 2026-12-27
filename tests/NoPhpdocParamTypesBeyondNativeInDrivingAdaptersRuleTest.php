<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * The rule as rules.neon builds it, with paths naming tests/data/http
 *
 * @extends RuleTestCase<NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule>
 */
class NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRuleTest extends RuleTestCase
{
    public function test_a_param_tag_narrower_than_the_native_type_of_a_public_method_under_the_paths_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/http/OrderController.php'], [
            [
                '`OrderController::show()` takes `$ids` as `list<int>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                10,
                'Declare only the native type (`array $ids`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result.',
            ],
        ]);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon', __DIR__ . '/paths.php'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule::class);
    }
}
