<?php

namespace Webminty\PersonName;

use Illuminate\Support\ServiceProvider;

class PersonNameServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'person-name');

        $this->publishes([
            __DIR__.'/../resources/lang' => $this->app->langPath('vendor/person-name'),
        ], 'person-name-translations');
    }

    public function register(): void
    {
        //
    }
}
