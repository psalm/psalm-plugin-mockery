# Psalm Plugin for Mockery
This plugin provides [Psalm](https://github.com/vimeo/psalm) support for the [Mockery Testing Framework](https://github.com/mockery/mockery)

## Installation
- `composer require --dev "psalm/plugin-mockery"`
- `./vendor/bin/psalm-plugin enable psalm/plugin-mockery`

## Contributing: ecosystem diff
A pull request that changes the PHP files in the root, `Hooks/`, `stubs/`, `composer.json` or the workflow of the check runs [psalm/ecosystem-diff](https://github.com/psalm/ecosystem-diff). Psalm analyses the tests of the real projects in the `default` group of `tests/ecosystem/apps.yml` with the plugin of the base and of the head. One comment on the pull request shows the issues that were added, removed and changed. A difference never fails the check, so read samples and decide whether each change is intended.

A member, owner or collaborator can run more with a comment: `/ecosystem-diff all` takes every project, and `/ecosystem-diff help` lists all names. A pull request from a fork gets its automatic report in the job summary instead of a comment.

The same check runs on your machine. It needs git, PHP, Composer and [yq](https://github.com/mikefarah/yq) 4, and it measures committed changes only:

```bash
tests/ecosystem/run <branch>              # the branch against its merge base with master
tests/ecosystem/run --apps koel <branch>  # also the project koel
tests/ecosystem/run --self-check <ref>    # one commit as both sides, exit code 0 without a difference
```

No difference proves something only when a project uses the feature that you changed. When none does, only a test proves the change.
