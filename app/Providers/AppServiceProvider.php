<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('isSuper', function (User $user) {
            return $user->type == 'super';
        });

        Gate::define('isOwner', function (User $user) {
            return $user->type == 'owner';
        });

        Gate::define('isManager', function (User $user){
            return $user->type == 'manager';
        });

        Gate::define('isManagerwapp', function (User $user){
            return $user->type == 'managerwapp';
        });

        Gate::define('isSupermanager', function (User $user){
            return $user->type == 'supermanager';
        });

        Gate::define('isController', function (User $user) {
            return $user->type == 'controller';
        });

        Gate::define('isOperator', function (User $user) {
            return $user->type == 'operator';
        });
    }
}
