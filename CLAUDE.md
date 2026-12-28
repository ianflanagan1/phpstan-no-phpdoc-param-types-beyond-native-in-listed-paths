# phpstan-no-phpdoc-param-types-beyond-native-in-listed-paths

A PHPStan rule, published as a Composer package, that reports a parameter of a driving adapter's public method (a class under the configured `paths`, which a framework calls through reflection) whose PHPDoc type says more than its native type, since nothing checks the framework's call against the tag.

## Checks

The project uses its own tools, not the PHP preset, because it supports PHP 8.3 to 8.5 (the CI matrix) and its fixtures in `tests/data/` break rules on purpose.

The git pre-commit hook, `.githooks/pre-commit`, which `task setup` turns on, runs `task pre-commit`. That task refuses to run while the working tree has unstaged changes or untracked files, so commit with `git add -A && git commit -m "…"`. No Claude Code hook checks this project.

Run each as `devbox run -- task <name>`:

| Task | Runs |
|---|---|
| `fix` | `vendor/bin/php-cs-fixer fix --show-progress none`, with `.php-cs-fixer.php` |
| `fix:check` | `vendor/bin/php-cs-fixer check --show-progress none --diff` |
| `lint` | Nothing: the project has no rules of its own yet |
| `analyze` | `vendor/bin/phpstan analyse --no-progress`, with `phpstan.neon` |
| `test:unit` | `vendor/bin/phpunit` |
| `test:all` (alias `test`) | `test:unit`; there are no other tests |
| `pre-commit` | Refuses unless everything is staged, then `fix`, `lint`, `analyze`, `test:unit`, then `git add -A`; the hook and `task agent:land` run it |
| `check` | `fix:check`, `lint`, `analyze`, `test:all`; for CI |

Parallel agent sessions each work in a slot of the agent worktree pool (`task agent:start`; see `~/projects/go/agent-worktrees/README.md`), configured by `.config/agent-worktrees.toml`. A slot is at `~/agent-worktrees/php/phpstan-rules/no-phpdoc-param-types-beyond-native-in-listed-paths/slot-NN`, so a path to anything outside the repository must not be relative.

@~/projects/go/agent-worktrees/AGENT.md
