# Laravel Doctrine Support

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/doctrine-support.svg?style=flat-square)](https://packagist.org/packages/larapack/doctrine-support)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/doctrine-support.svg?style=flat-square)](https://packagist.org/packages/larapack/doctrine-support)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/doctrine-support/php.svg?style=flat-square)](https://packagist.org/packages/larapack/doctrine-support)
[![Laravel](https://img.shields.io/badge/laravel-6%20%E2%80%93%2010-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/doctrine-support/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/doctrine-support/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/doctrine-support.svg?style=flat-square)](LICENSE)

Use `->change()` and `renameColumn()` in your migrations on tables that have **`enum` columns**, on MySQL and MariaDB.

On Laravel 6 to 10, changing columns goes through [Doctrine DBAL](https://www.doctrine-project.org/projects/dbal.html), which does not know the `enum` type. Without this package, touching any column on a table with an enum fails:

```
Doctrine\DBAL\Exception: Unknown database type enum requested,
Doctrine\DBAL\Platforms\MySQL80Platform may not support it.
```

## Do I need this?

| Laravel | Need this package? |
|---|---|
| **11 and newer** | **No.** Laravel 11 dropped Doctrine DBAL and changes columns natively, `enum` included. Remove this package when you upgrade. |
| 6 – 10 | **Yes**, if you use `enum` columns and change or rename columns in migrations. |
| 5.x | Use the older [`v0.1.x`](https://github.com/larapack/doctrine-support/tree/v0.1.9) releases. |

## Installation

```bash
composer require larapack/doctrine-support
```

The service provider is registered automatically through package discovery. You're good to go! 🎉

## Usage

Write your migrations as usual:

```php
Schema::table('orders', function (Blueprint $table) {
    // Change another column on a table that has enum columns
    $table->string('note', 500)->nullable()->change();

    // Add, remove or reorder the values of an enum column
    $table->enum('status', ['pending', 'paid', 'refunded'])->default('pending')->change();

    // Turn a string column into an enum
    $table->enum('channel', ['web', 'shop'])->nullable()->change();

    // Rename an enum column
    $table->renameColumn('label', 'tag');
});
```

Defaults and `NULL` are kept as they are, MariaDB included, and enum values that contain quotes or backslashes are escaped correctly.

## Compatibility

| larapack/doctrine-support | Laravel | Doctrine DBAL | PHP |
|---|---|---|---|
| 1.x | 6 – 10 | 2.10+ and 3.x | 7.2 – 8.3 |
| 0.1.x | 5.3 – 6 | 2.5+ | 7.x |

Tested on MySQL 8.0 and MariaDB 10.11.

> **Renaming enum columns** uses `ALTER TABLE ... RENAME COLUMN`, which needs MySQL 8.0.3+ or MariaDB 10.5.2+. On older servers, rename enum columns with a raw `DB::statement('ALTER TABLE ... CHANGE ...')`.

## How it works

The package swaps in its own MySQL connection that:

1. Registers an `enum` Doctrine type that writes `ENUM('a', 'b', ...)` with properly quoted values.
2. Uses a schema manager that reads each enum column's allowed values, so Doctrine can rebuild it without losing them.
3. Renames columns natively when the server supports it, so the column definition is never rebuilt.

It works with both the Doctrine driver Laravel uses on DBAL 2 and the one it ships for DBAL 3.

## Testing

The tests need a MySQL or MariaDB database:

```bash
DB_HOST=127.0.0.1 DB_DATABASE=testing DB_USERNAME=root composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.
