# phpstan-no-phpdoc-param-types-beyond-native-in-driving-adapters

A PHPStan rule that reports a parameter of a driving adapter's public method whose PHPDoc type says more than its native type. A framework calls a driving adapter (a controller, a command or message handler) through reflection, so PHPStan checks no call against the PHPDoc type, yet takes it as true in the method's body.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-phpdoc-param-types-beyond-native-in-driving-adapters
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the rule is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-phpdoc-param-types-beyond-native-in-driving-adapters/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.1+.

## What it reports

To be written.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # Pint, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with Pint, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and Pint skip them.

## License

MIT
