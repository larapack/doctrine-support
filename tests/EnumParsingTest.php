<?php

namespace Larapack\DoctrineSupport\Tests;

use Larapack\DoctrineSupport\Managers\MySqlSchemaManager;
use PHPUnit\Framework\TestCase;

class EnumParsingTest extends TestCase
{
    public function testItParsesEnumValues()
    {
        $this->assertSame(['a', 'b'], MySqlSchemaManager::parseEnumValues("enum('a','b')"));
        $this->assertSame(['a', 'b'], MySqlSchemaManager::parseEnumValues("ENUM('a', 'b')"));
    }

    public function testItParsesEscapedQuotesAndBackslashes()
    {
        $this->assertSame(["it's", 'back\\slash', ''], MySqlSchemaManager::parseEnumValues("enum('it''s','back\\\\slash','')"));
    }

    public function testItIgnoresOtherTypes()
    {
        $this->assertSame([], MySqlSchemaManager::parseEnumValues('varchar(255)'));
    }
}
