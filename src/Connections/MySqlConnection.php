<?php

namespace Larapack\DoctrineSupport\Connections;

use Doctrine\DBAL\Types\Type;
use Illuminate\Database\MySqlConnection as IlluminateMySqlConnection;
use Illuminate\Database\PDO\MySqlDriver as IlluminateMySqlDriver;
use Larapack\DoctrineSupport\Drivers\LegacyMySqlDriver;
use Larapack\DoctrineSupport\Drivers\MySqlDriver;
use Larapack\DoctrineSupport\Schema\MySqlGrammar;
use Larapack\DoctrineSupport\Types\EnumType;

class MySqlConnection extends IlluminateMySqlConnection
{
    /**
     * Doctrine types to register, keyed by the database type name.
     *
     * @var array
     */
    protected static $doctrineTypes = [
        'enum' => EnumType::class,
    ];

    /**
     * {@inheritdoc}
     */
    protected function getDefaultSchemaGrammar()
    {
        $grammar = new MySqlGrammar();

        // Laravel 10 gives the grammar the connection; earlier versions do not.
        if (method_exists($grammar, 'setConnection')) {
            $grammar->setConnection($this);
        }

        return $this->withTablePrefix($grammar);
    }

    /**
     * {@inheritdoc}
     *
     * Laravel 8+ ships its own PDO driver for DBAL 3, while Laravel 6 and 7
     * (and Laravel 8 on DBAL 2) use Doctrine's PDOMySql driver. We extend
     * whichever one Laravel picked, so only the schema manager changes.
     */
    protected function getDoctrineDriver()
    {
        if (parent::getDoctrineDriver() instanceof IlluminateMySqlDriver) {
            return new MySqlDriver();
        }

        return new LegacyMySqlDriver();
    }

    /**
     * {@inheritdoc}
     *
     * The Doctrine types are registered the first time the Doctrine
     * connection is created, so no database connection is opened early.
     */
    public function getDoctrineConnection()
    {
        $isNew = is_null($this->doctrineConnection);

        $connection = parent::getDoctrineConnection();

        if ($isNew) {
            $platform = $connection->getDatabasePlatform();

            foreach (static::$doctrineTypes as $name => $class) {
                if (! Type::hasType($name)) {
                    Type::addType($name, $class);
                }

                $platform->registerDoctrineTypeMapping($name, $name);
            }
        }

        return $connection;
    }
}
