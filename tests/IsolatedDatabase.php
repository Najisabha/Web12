<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;

trait IsolatedDatabase
{
    use RefreshDatabase { refreshDatabase as private runDatabaseRefresh; }

    public function refreshDatabase(): void
    {
        if (config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || config('database.connections.sqlite.url')) {
            throw new \RuntimeException('Database tests require in-memory SQLite.');
        }

        $this->runDatabaseRefresh();
    }
}
