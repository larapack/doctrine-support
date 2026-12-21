<?php

namespace Larapack\DoctrineSupport\Schema;

use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\MySqlGrammar as IlluminateMySqlGrammar;
use Illuminate\Support\Fluent;
use PDO;

class MySqlGrammar extends IlluminateMySqlGrammar
{
    /**
     * {@inheritdoc}
     *
     * Doctrine rebuilds the whole column when renaming it and loses the
     * allowed values of `enum` columns. MySQL 8.0.3+ and MariaDB 10.5.2+
     * can rename a column natively, which keeps its definition intact.
     */
    public function compileRenameColumn(Blueprint $blueprint, Fluent $command, Connection $connection)
    {
        if (! static::supportsNativeRename($connection)) {
            return parent::compileRenameColumn($blueprint, $command, $connection);
        }

        return sprintf(
            'alter table %s rename column %s to %s',
            $this->wrapTable($blueprint),
            $this->wrap($command->from),
            $this->wrap($command->to)
        );
    }

    /**
     * Determine if the server supports `ALTER TABLE ... RENAME COLUMN`.
     *
     * @param \Illuminate\Database\Connection $connection
     *
     * @return bool
     */
    public static function supportsNativeRename(Connection $connection)
    {
        $version = (string) $connection->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION);

        if (stripos($version, 'mariadb') !== false) {
            return preg_match('/(\d+\.\d+\.\d+)-mariadb/i', $version, $matches) === 1
                && version_compare($matches[1], '10.5.2', '>=');
        }

        return preg_match('/^(\d+\.\d+\.\d+)/', $version, $matches) === 1
            && version_compare($matches[1], '8.0.3', '>=');
    }
}
