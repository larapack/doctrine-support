# Changelog

All notable changes to `larapack/doctrine-support` are documented in this file.

## [1.0.0] - Unreleased

### Added
- Support for Laravel 6, 7, 8, 9 and 10.
- Support for Doctrine DBAL 3 alongside DBAL 2.10+.
- Renaming enum columns with `renameColumn()`, using `ALTER TABLE ... RENAME COLUMN` on MySQL 8.0.3+ and MariaDB 10.5.2+.
- Changing a non-enum column into an enum with `->enum(...)->change()`.
- Test suite against MySQL 8.0 and MariaDB 10.11, and GitHub Actions CI for every supported Laravel and DBAL combination.
- README badges, a "Do I need this?" table, CHANGELOG and CONTRIBUTING guide.

### Fixed
- Nullable enum columns got the string `'NULL'` as their default on MariaDB ([#15](https://github.com/larapack/doctrine-support/issues/15)). Column defaults are now read by Doctrine itself, so MariaDB's quoted defaults are handled correctly.
- Enum values containing quotes or backslashes are now escaped.
- The Doctrine connection is no longer created, and the database no longer contacted, as soon as the connection is resolved. Types are registered when Doctrine is first used.

### Removed
- Laravel 5.x support. Laravel 5 users can keep using `v0.1.x`.

## [0.1.9] - 2019-09-05

- Laravel 6 support.
