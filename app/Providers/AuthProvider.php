<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AuthProvider extends ServiceProvider
{
    public function boot(): void
    {
        Auth::provider('plaintext', function ($app, array $config) {
            return new PlaintextUserProvider($app['hash'], $config['model']);
        });
    }
}
