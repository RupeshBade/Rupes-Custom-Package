<?php

namespace Rupes\JetConverter;

use Illuminate\Support\ServiceProvider;

class JetConverterServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('jet-converter',function ($app) {
            return new JetConverter();
        });
    }

    public function boot()
    {
        //
    }
}