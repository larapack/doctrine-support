<?php

namespace Larapack\DoctrineSupport\Drivers;

use Doctrine\DBAL\Driver\PDOMySql\Driver;

/**
 * Used on Laravel 6 and 7, and on Laravel 8 with DBAL 2.
 */
class LegacyMySqlDriver extends Driver
{
    use CreatesSchemaManager;
}
