<?php

namespace Larapack\DoctrineSupport\Tests;

use Illuminate\Support\Facades\DB;
use Larapack\DoctrineSupport\DoctrineSupportServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [DoctrineSupportServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('database.default', 'mysql');
        $app['config']->set('database.connections.mysql', [
            'driver'    => 'mysql',
            'host'      => getenv('DB_HOST') ?: '127.0.0.1',
            'port'      => getenv('DB_PORT') ?: '3306',
            'database'  => getenv('DB_DATABASE') ?: 'testing',
            'username'  => getenv('DB_USERNAME') ?: 'root',
            'password'  => getenv('DB_PASSWORD') ?: '',
            'charset'   => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix'    => '',
            'strict'    => true,
            'engine'    => null,
        ]);
    }

    /**
     * Get a column as MySQL describes it: Type, Null and Default.
     *
     * @param string $table
     * @param string $column
     *
     * @return object
     */
    protected function describeColumn($table, $column)
    {
        $columns = DB::select("SHOW COLUMNS FROM `{$table}` WHERE Field = ?", [$column]);

        $this->assertCount(1, $columns, "Column [{$column}] was not found.");

        return $columns[0];
    }
}
