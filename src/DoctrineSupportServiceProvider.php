<?php

namespace Larapack\DoctrineSupport;

use Illuminate\Database\Connection;
use Illuminate\Support\ServiceProvider;
use Larapack\DoctrineSupport\Connections\MySqlConnection;

class DoctrineSupportServiceProvider extends ServiceProvider
{
    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        Connection::resolverFor('mysql', function ($connection, $database, $prefix = '', array $config = []) {
            return new MySqlConnection($connection, $database, $prefix, $config);
        });
    }
}
