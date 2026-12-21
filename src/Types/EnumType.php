<?php

namespace Larapack\DoctrineSupport\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

class EnumType extends Type
{
    const ENUM = 'enum';

    /**
     * {@inheritdoc}
     */
    public function getSQLDeclaration(array $column, AbstractPlatform $platform)
    {
        // `allowed` comes from Laravel's ->enum('name', [...]) and from the schema manager.
        // `options` is kept for code written against earlier versions of this package.
        $values = isset($column['allowed']) ? $column['allowed'] : (isset($column['options']) ? $column['options'] : []);

        if (empty($values)) {
            return "ENUM('')";
        }

        return 'ENUM('.implode(', ', array_map([$platform, 'quoteStringLiteral'], $values)).')';
    }

    /**
     * {@inheritdoc}
     */
    public function getName()
    {
        return static::ENUM;
    }
}
