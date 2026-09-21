<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        \Illuminate\Database\Connection::resolverFor('sqlite', function ($connection, $database, $prefix, $config) {
            return new class($connection, $database, $prefix, $config) extends \Illuminate\Database\SQLiteConnection {
                public function statement($query, $bindings = [])
                {
                    if (stripos($query, 'MODIFY file_path') !== false) {
                        return true;
                    }
                    return parent::statement($query, $bindings);
                }
            };
        });

        parent::setUp();
    }
}
