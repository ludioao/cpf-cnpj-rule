<?php

namespace Pixelize\CpfCnpj\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Pixelize\CpfCnpj\Laravel\CpfCnpjServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [CpfCnpjServiceProvider::class];
    }
}
