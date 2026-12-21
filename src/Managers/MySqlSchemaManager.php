<?php

namespace Larapack\DoctrineSupport\Managers;

use Larapack\DoctrineSupport\Types\EnumType;

// DBAL 3 renamed MySqlSchemaManager to MySQLSchemaManager. Extend whichever is installed.
if (! class_exists(BaseMySqlSchemaManager::class, false)) {
    class_alias(
        class_exists('Doctrine\DBAL\Schema\MySQLSchemaManager')
            ? 'Doctrine\DBAL\Schema\MySQLSchemaManager'
            : 'Doctrine\DBAL\Schema\MySqlSchemaManager',
        BaseMySqlSchemaManager::class
    );
}

class MySqlSchemaManager extends BaseMySqlSchemaManager
{
    /**
     * {@inheritdoc}
     *
     * Doctrine builds the column (defaults, nullability, collation, MariaDB
     * quirks); we only attach the allowed values of `enum` columns.
     */
    protected function _getPortableTableColumnDefinition($tableColumn)
    {
        $column = parent::_getPortableTableColumnDefinition($tableColumn);

        if ($column->getType() instanceof EnumType) {
            $keys = array_change_key_case($tableColumn, CASE_LOWER);

            $column->setPlatformOption('allowed', static::parseEnumValues($keys['type']));
        }

        return $column;
    }

    /**
     * Get the allowed values from a column type such as `enum('a','b')`.
     *
     * @param string $type
     *
     * @return array
     */
    public static function parseEnumValues($type)
    {
        if (! preg_match('/^enum\((.*)\)$/is', trim($type), $matches)) {
            return [];
        }

        preg_match_all("/'((?:[^'\\\\]|''|\\\\.)*)'/s", $matches[1], $values);

        return array_map(function ($value) {
            return stripcslashes(str_replace("''", "'", $value));
        }, $values[1]);
    }
}
