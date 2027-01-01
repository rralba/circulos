<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    public function boot()
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability) {
            // Un rol con all-access permite cualquier autorización.
            if ($user->roles()->where('special', 'all-access')->exists()) {
                return true;
            }

            // Un rol con no-access deniega las autorizaciones.
            if ($user->roles()->where('special', 'no-access')->exists()) {
                return false;
            }

            // Los demás usuarios siguen la autorización normal de Spatie.
            return null;
        });
    }
}

