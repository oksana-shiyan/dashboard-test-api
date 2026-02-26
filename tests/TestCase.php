<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;
use Mockery;

/**
 * Class TestCase
 * @package Tests
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->initDataBase();
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    protected function initDataBase(): void
    {
        if (!is_dir(storage_path('/db'))) {
            mkdir(storage_path('/db'));
            chmod(storage_path('/db'), 0777);
        }

        if (!file_exists('./storage/db/testdb-example.sqlite')) {
            $handler = fopen(storage_path('db/testdb.sqlite'), 'w');
            fclose($handler);

            chmod('./storage/db/testdb.sqlite', 0777);

            $this->artisan('migrate');

            copy('./storage/db/testdb.sqlite', './storage/db/testdb-example.sqlite');

            chmod('./storage/db/testdb-example.sqlite', 0777);
        }

        copy('./storage/db/testdb-example.sqlite', './storage/db/testdb.sqlite');
    }

    protected function arrayKeysToCamelCase(array $array)
    {
        $res = [];

        foreach ($array as $key => $value) {
            $res[Str::camel($key)] = $value;
        }

        return $res;
    }
}
