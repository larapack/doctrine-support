<?php

namespace Larapack\DoctrineSupport\Drivers;

use Illuminate\Database\PDO\MySqlDriver as IlluminateMySqlDriver;

/**
 * Used on Laravel 8+ with the driver Laravel ships for DBAL 3.
 */
class MySqlDriver extends IlluminateMySqlDriver
{
    use CreatesSchemaManager;
}
