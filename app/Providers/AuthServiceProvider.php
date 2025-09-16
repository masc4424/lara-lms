<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;
use Laravel\Passport\Console\ClientCommand;
use Laravel\Passport\Console\InstallCommand;
use Laravel\Passport\Console\KeysCommand;


use Illuminate\Support\Facades\Auth;
use App\Guards\CustomSessionGuard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Session\Store;
use Illuminate\Contracts\Cookie\QueueingFactory as CookieJar; // Correct Namespace
use Symfony\Component\HttpFoundation\Request;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
        //Passport::routes();
       
        Auth::extend('custom_session', function ($app, $name, array $config) {
        return new CustomSessionGuard(
            $name,
            Auth::createUserProvider($config['provider']),
            $app->make(Store::class),
            
            $app->make(Request::class), // Then Request
            $app->make(CookieJar::class), // CookieJar first
        );
    });

         Passport::tokensExpireIn(now()->addDays(10));
        Passport::refreshTokensExpireIn(now()->addDays(30));


        $this->commands([
            InstallCommand::class,
            ClientCommand::class,
            KeysCommand::class,
        ]);
        //
    }
}
