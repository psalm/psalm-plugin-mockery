# Contributing

## Pull requests

The PR title is a [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) header, because release notes are built from PR titles:

```text
<type>(<scope>): <description>
```

Example: `fix(spy): keep the mocked class after shouldIgnoreMissing()`

1. Pick the type by what the change does for plugin users. Take the first rule that matches:
    * `revert`: undoes an earlier change
    * `fix`: removes a false positive, a wrong inferred type or a crash
    * `feat`: adds a check, an option or a more precise type
    * `perf`: makes analysis faster without changing its results
    * otherwise the purpose: `refactor`, `test`, `docs`, `build` (dependencies), `ci` or `chore`
2. The scope is optional. Use the feature area: `mock`, `spy`, `expectation`, `phpunit`, `stubs`.
3. Mark a change that users must act on with `!`: `feat!: drop support for Mockery 1.0`.
4. Write the description in the imperative mood, start it with a lowercase letter, and leave out the final period and the issue number. Reference the issue in the PR body (`Fixes #123`).

`feat` and `!` raise the minor version, everything else the patch version.

Three labels change the release notes: `release:removed` and `release:deprecation` move the PR to a section of that name, `release:skip-changelog` leaves it out.

A merge to `master` creates or updates the draft of the next release. A maintainer checks the version and publishes it.

## Checks

`composer check` runs the code style, the fixtures in `tests/psalm` and Psalm. A pull request that changes the plugin is also compared on real projects, see [Ecosystem diff](tests/ecosystem/README.md).
