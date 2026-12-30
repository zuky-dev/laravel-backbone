<?php

namespace Tests;

use App\Core\Constants\Database\DbConstants;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * The tests must never touch a real database, traits like `RefreshDatabase` delete everything in it
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        foreach ([DbConstants::CONNECTION_MAIN, DbConstants::CONNECTION_LOGS] as $connection) {
            if ($app['db']->connection($connection)->getDriverName() !== 'sqlite') {
                throw new RuntimeException("The tests would use a real database in the connection [$connection].");
            }
        }

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        // The tests do not need the built assets
        $this->withoutVite();
    }
}
