# Contributing

```bash
composer install
composer check   # PHPStan (level max) and PHPUnit
```

flatdown is a set of heuristics, so a bug report is most useful as a pair: the
exact input text and the Markdown you expected. For a fix, add that pair to
`tests/Feature/RegressionTest.php` first and check that it fails.

Add user-visible changes to the `Unreleased` section of `CHANGELOG.md`.

## Releasing

1. In `CHANGELOG.md`, move the `Unreleased` entries under a new
   `## [X.Y.Z] - YYYY-MM-DD` heading and update the links at the bottom.
2. Merge to `master` and wait for the tests to pass.
3. Tag and push:

   ```bash
   git tag -a vX.Y.Z -m vX.Y.Z
   git push origin vX.Y.Z
   ```

The `release` workflow reruns the tests, then creates a GitHub release from the
changelog section. It fails if the changelog has no entry for the tag.
Packagist picks up the tag through its GitHub integration.
