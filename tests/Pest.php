<?php

use Webminty\PersonName\PersonNameServiceProvider;

uses(Orchestra\Testbench\TestCase::class)
    ->in(__DIR__);

function getEnvironmentSetUp($app): void
{
    //
}

function getPackageProviders($app): array
{
    return [PersonNameServiceProvider::class];
}
