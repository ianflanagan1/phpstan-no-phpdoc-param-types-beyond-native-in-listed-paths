# phpstan-no-phpdoc-param-types-beyond-native-in-listed-paths

A PHPStan rule that reports a parameter of a public method, in a class under the directories its `paths` parameter lists, whose PHPDoc type says more than its native type. List the directories of driving adapters: a framework calls a driving adapter (a controller, a command or message handler) through reflection, so PHPStan checks no call against the PHPDoc type, yet takes it as true in the method's body.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-phpdoc-param-types-beyond-native-in-listed-paths
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the rule is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-phpdoc-param-types-beyond-native-in-listed-paths/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.1+.

## Configuration

The rule reports nothing until its `paths` parameter names the directories whose classes are driving adapters: code a framework calls through reflection, such as controllers and command and message handlers. Each path is relative to the directory PHPStan runs in, or absolute. The default is an empty list.

```neon
parameters:
    noPhpdocParamTypesBeyondNativeInListedPaths:
        paths:
            - src/Http
            - src/Console
```

## What it reports

On each public method, the constructor included, of a class (named or anonymous) whose file is under one of the paths, each parameter whose PHPDoc type says more than its native type: every value of the PHPDoc type is one of the native type, and some value of the native type isn't one of the PHPDoc type. PHPStan checks a PHPDoc parameter type at each call it sees, but a framework that calls the method through reflection makes a call PHPStan doesn't see, so nothing checks the value it passes against the tag, while PHPStan takes the tag as true in the method's body.

The PHPDoc type comes from any tag PHPStan reads: `@param`, `@phpstan-param`, `@psalm-param`, a promoted constructor parameter's `@var`, `@phpstan-var` or `@psalm-var`, or a tag the method inherits from one it overrides or implements. A template type counts as its bound. A method a class takes from a trait is reported in the trait, naming the class.

Identifier: `drivingAdapter.phpDocParamType`.

The error is reported on the tag's line, or on the parameter's where the tag is inherited. The message quotes the type as the tag writes it, and the tip gives the fix for the case.

A tag on a parameter with a native type:

```php
final readonly class OrderController
{
    /**
     * @param list<int> $ids
     */
    public function show(array $ids): string
```

```text
`OrderController::show()` takes `$ids` as `list<int>` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.
💡 Declare only the native type (`array $ids`): delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don't check the value with `assert()` or a check that throws in the method; parse it in the factory method.
```

A tag on a parameter with no native type, where one native type holds every value of the PHPDoc type:

```php
/**
 * @param non-empty-string|null $name
 */
public function handle($name): void
```

```text
`Untyped::handle()` takes `$name` as `non-empty-string|null` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.
💡 Declare only the native type (`?string $name`): add it, delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don't check the value with `assert()` or a check that throws in the method; parse it in the factory method.
```

Where no one native type does:

```php
/**
 * @param int|string $key
 */
public function handle($key): void
```

```text
`Untyped::handle()` takes `$key` as `int|string` by PHPDoc, but a framework calls it through reflection, and nothing checks that call against the tag.
💡 Give `$key` a native type that covers `int|string`, delete the `@param` tag, and pass the value to a factory method that parses it and returns a Result. Don't check the value with `assert()` or a check that throws in the method; parse it in the factory method.
```

A type the method inherits:

```php
interface ShowsOrders
{
    /**
     * @param list<int> $ids
     */
    public function show(array $ids): string;
}

final readonly class InheritsTags implements ShowsOrders
{
    public function show(array $ids): string
```

```text
`InheritsTags::show()` takes `$ids` as `list<int>` by a PHPDoc tag it inherits, but a framework calls it through reflection, and nothing checks that call against the tag.
💡 Give `show()` its own PHPDoc `@param array $ids`, which says no more than the native type and replaces the inherited tag, and pass the value to a factory method that parses it and returns a Result. Don't check the value with `assert()` or a check that throws in the method; parse it in the factory method.
```

An inherited type on a parameter with no native type gets "Declare the native type (`string $format`), give `show()` its own PHPDoc `@param string $format`, which replaces the inherited tag, …", or, where no one native type holds the PHPDoc type, "Give `$format` a native type that covers `…`, and `show()` its own PHPDoc `@param` of that type, which replaces the inherited tag, …".

Every tip ends: "Don't check the value with `assert()` or a check that throws in the method; parse it in the factory method."

In an anonymous class the message begins "The anonymous class's `show()` takes …".

## What it allows

- A PHPDoc type that says no more than the native type: `@param array $ids`, `mixed[]`, `array<mixed>` or `array<array-key, mixed>` on `array $ids`, `int|null` on `?int`, `@template T` with `@param T` on an untyped parameter, or `@template T of Order` with `@param T` on `Order $order`.
- A PHPDoc type wider than the native type, or incompatible with it, which PHPStan doesn't take (and reports itself).
- Protected and private methods, and methods of interfaces and enums.
- Classes whose files aren't under one of the paths. A path names a directory, so `src/Http` doesn't cover `src/HttpClient`.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
