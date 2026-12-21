<?php

namespace Larapack\DoctrineSupport\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Larapack\DoctrineSupport\Connections\MySqlConnection;

class EnumColumnTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('orders');

        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('status', ['pending', 'paid'])->default('pending');
            $table->enum('channel', ['web', 'shop'])->nullable();
            $table->string('note')->nullable();
        });

        // Laravel does not escape enum values when creating a table, so add this one by hand.
        DB::statement("ALTER TABLE `orders` ADD `label` ENUM('it''s', 'back\\\\slash', 'plain') NOT NULL DEFAULT 'it''s'");
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('orders');

        parent::tearDown();
    }

    public function testTheMySqlConnectionIsReplaced()
    {
        $this->assertInstanceOf(MySqlConnection::class, DB::connection());
    }

    public function testAnotherColumnCanBeChangedOnATableWithEnumColumns()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('note', 500)->nullable()->change();
        });

        $this->assertSame('varchar(500)', $this->describeColumn('orders', 'note')->Type);

        $status = $this->describeColumn('orders', 'status');
        $this->assertSame("enum('pending','paid')", $status->Type);
        $this->assertSame('pending', $status->Default);
        $this->assertSame('NO', $status->Null);
    }

    public function testEnumValuesCanBeChanged()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', ['pending', 'paid', 'refunded'])->default('pending')->change();
        });

        $status = $this->describeColumn('orders', 'status');
        $this->assertSame("enum('pending','paid','refunded')", $status->Type);
        $this->assertSame('pending', $status->Default);
    }

    /**
     * @see https://github.com/larapack/doctrine-support/issues/15
     */
    public function testNullableEnumKeepsANullDefault()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('note', 500)->nullable()->change();
            $table->enum('channel', ['web', 'shop', 'app'])->nullable()->change();
        });

        $channel = $this->describeColumn('orders', 'channel');
        $this->assertSame("enum('web','shop','app')", $channel->Type);
        $this->assertSame('YES', $channel->Null);
        $this->assertNull($channel->Default);
    }

    public function testAStringColumnCanBeChangedToAnEnum()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('note', ['short', 'long'])->nullable()->change();
        });

        $this->assertSame("enum('short','long')", $this->describeColumn('orders', 'note')->Type);
    }

    public function testEnumValuesWithQuotesAndBackslashesSurviveAChange()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('note', 500)->nullable()->change();
        });

        DB::table('orders')->insert(['label' => 'back\\slash']);
        DB::table('orders')->insert(['note' => 'uses the default label']);

        $label = $this->describeColumn('orders', 'label');
        $this->assertSame("it's", $label->Default);
        $this->assertSame(['back\\slash', "it's"], DB::table('orders')->orderBy('id')->pluck('label')->all());
    }

    public function testAnEnumColumnWithQuotesCanBeChanged()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('label', ["it's", 'back\\slash', 'plain', 'new'])->default("it's")->change();
        });

        $this->assertSame("enum('it''s','back\\\\slash','plain','new')", $this->describeColumn('orders', 'label')->Type);
    }

    public function testAnEnumColumnCanBeRenamed()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('label', 'tag');
        });

        $tag = $this->describeColumn('orders', 'tag');
        $this->assertSame("enum('it''s','back\\\\slash','plain')", $tag->Type);
        $this->assertSame("it's", $tag->Default);
    }
}
