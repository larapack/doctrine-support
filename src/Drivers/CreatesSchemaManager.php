<?php

namespace Larapack\DoctrineSupport\Drivers;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Larapack\DoctrineSupport\Managers\MySqlSchemaManager;

trait CreatesSchemaManager
{
    /**
     * Get the schema manager that understands `enum` columns.
     *
     * DBAL 2 passes only the connection, DBAL 3 also passes the platform.
     *
     * @param \Doctrine\DBAL\Connection                      $conn
     * @param \Doctrine\DBAL\Platforms\AbstractPlatform|null $platform
     *
     * @return \Larapack\DoctrineSupport\Managers\MySqlSchemaManager
     */
    public function getSchemaManager(Connection $conn, ?AbstractPlatform $platform = null)
    {
        return new MySqlSchemaManager($conn, $platform ?: $conn->getDatabasePlatform());
    }
}
