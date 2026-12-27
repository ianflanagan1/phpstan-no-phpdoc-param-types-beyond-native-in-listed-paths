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
                'Declare only the native type (`array $ids`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
        ]);
    }

    public function test_every_tag_that_types_a_parameter_is_reported_quoting_the_type_as_written_on_the_tags_line(): void
    {
        $this->analyse([__DIR__ . '/data/http/EveryTagForm.php'], [
            [
                '`EveryTagForm::__construct()` takes `$ids` as `list<int>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                12,
                'Declare only the native type (`array $ids`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`EveryTagForm::__construct()` takes `$reason` as `non-empty-string` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                16,
                'Declare only the native type (`string $reason`): delete the `@var` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`EveryTagForm::__construct()` takes `$count` as `positive-int` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                18,
                'Declare only the native type (`int $count`): delete the `@phpstan-var` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`EveryTagForm::list()` takes `$page` as `positive-int` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                24,
                'Declare only the native type (`int $page`): delete the `@phpstan-param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`EveryTagForm::search()` takes `$query` as `non-empty-string` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                31,
                'Declare only the native type (`string $query`): delete the `@psalm-param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`EveryTagForm::page()` takes `$limit` as `int<1, 100>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                39,
                'Declare only the native type (`int $limit`): delete the `@phpstan-param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`EveryTagForm::maybe()` takes `$ids` as `list<int>|null` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                46,
                'Declare only the native type (`?array $ids`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`EveryTagForm::both()` takes `$orders` as `array<string, Order>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                53,
                'Declare only the native type (`array $orders`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`EveryTagForm::both()` takes `$note` as `non-empty-string` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                54,
                'Declare only the native type (`string $note`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
        ]);
    }

    public function test_an_untyped_parameter_is_given_the_native_type_that_covers_its_phpdoc_type_where_there_is_one(): void
    {
        $this->analyse([__DIR__ . '/data/http/Untyped.php'], [
            [
                '`Untyped::handle()` takes `$ids` as `list<int>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                12,
                'Declare only the native type (`array $ids`): add it, delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`Untyped::handle()` takes `$name` as `non-empty-string|null` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                13,
                'Declare only the native type (`?string $name`): add it, delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`Untyped::handle()` takes `$order` as `Order` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                14,
                'Declare only the native type (`\\IanFlanagan\\PhpstanRules\\NoPhpdocParamTypesBeyondNativeInDrivingAdapters\\Tests\\data\\orders\\Order $order`): add it, delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`Untyped::handle()` takes `$key` as `int|string` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                15,
                'Give `$key` a native type that covers `int|string`, delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
        ]);
    }

    public function test_an_inherited_phpdoc_type_is_reported_on_the_parameter_with_a_tip_to_replace_the_tag_in_the_methods_own_phpdoc(): void
    {
        $this->analyse([__DIR__ . '/data/http/InheritsTags.php'], [
            [
                '`InheritsTags::show()` takes `$format` as `non-empty-string` by a PHPDoc tag it inherits, but a framework calls it through reflection, and nothing checks that call against the tag.',
                14,
                'Declare the native type (`string $format`), give `show()` its own PHPDoc `@param string $format`, which replaces the inherited tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
            [
                '`InheritsTags::show()` takes `$ids` as `list<int>` by a PHPDoc tag it inherits, but a framework calls it through reflection, and nothing checks that call against the tag.',
                14,
                'Give `show()` its own PHPDoc `@param array $ids`, which says no more than the native type and replaces the inherited tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
        ]);
    }

    public function test_a_trait_method_is_reported_in_the_trait_naming_the_class_under_the_paths_that_uses_it(): void
    {
        $this->analyse([__DIR__ . '/data/http/UsesTrait.php', __DIR__ . '/data/orders/Paginates.php'], [
            [
                '`UsesTrait::page()` takes `$page` as `positive-int` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                10,
                'Declare only the native type (`int $page`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
        ]);
    }

    public function test_a_public_method_of_an_anonymous_class_under_the_paths_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/http/AnonymousClass.php'], [
            [
                'The anonymous class\'s `show()` takes `$ids` as `list<int>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                9,
                'Declare only the native type (`array $ids`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
        ]);
    }

    public function test_a_template_type_bounded_by_a_type_of_itself_is_reported_by_its_bound(): void
    {
        $this->analyse([__DIR__ . '/data/http/SelfBound.php'], [
            [
                '`SelfBound::compare()` takes `$value` as `T` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.',
                18,
                'Declare only the native type (`Comparable $value`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don\'t check the value with `assert()` or a check that throws in the method; parse it in the factory method.',
            ],
        ]);
    }

    public function test_phpdoc_types_that_say_no_more_than_the_native_type_and_methods_that_are_not_public_or_not_of_a_class_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/http/Allowed.php'], []);
    }

    public function test_classes_outside_the_paths_are_allowed_even_in_a_directory_whose_name_starts_with_a_paths(): void
    {
        $this->analyse([__DIR__ . '/data/orders/OrderService.php', __DIR__ . '/data/http-client/OrdersClient.php'], []);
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
