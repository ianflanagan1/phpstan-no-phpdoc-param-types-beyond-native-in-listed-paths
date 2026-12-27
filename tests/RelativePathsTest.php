<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\Tests;

use IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * The rule with paths relative to a working directory at the repository's root, written with a
 * trailing separator, and with `./` and `..` segments
 *
 * @extends RuleTestCase<NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule>
 */
class RelativePathsTest extends RuleTestCase
{
    public function test_paths_are_read_relative_to_the_working_directory(): void
    {
        $this->analyse([__DIR__ . '/data/http/OrderController.php', __DIR__ . '/data/orders/OrderService.php'], [
            [
                '`OrderController::show()` takes `$ids` as `list<int>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                10,
                'Declare only the native type (`array $ids`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`OrderService::cancel()` takes `$ids` as `list<int>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                10,
                'Declare only the native type (`array $ids`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
        ]);
    }

    #[Override]
    protected function getRule(): Rule
    {
        return new NoPhpdocParamTypesBeyondNativeInDrivingAdaptersRule(dirname(__DIR__), ['tests/data/http/', './tests/data/http-client/../orders']);
    }
}
