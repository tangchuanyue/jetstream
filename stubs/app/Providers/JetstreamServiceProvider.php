<?php

namespace App\Providers;

use App\Actions\Jetstream\ConfirmTwoFactorAuthentication;
use App\Actions\Jetstream\DeleteUser;
use App\Actions\Jetstream\DisableTwoFactorAuthentication;
use App\Actions\Jetstream\EnableTwoFactorAuthentication;
use App\Actions\Jetstream\GenerateNewRecoveryCodes;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Laravel\Jetstream\Contracts\ConfirmsTwoFactorAuthentication as ConfirmsTwoFactorAuthenticationContract;
use Laravel\Jetstream\Contracts\DeletesUsers;
use Laravel\Jetstream\Contracts\DisablesTwoFactorAuthentication as DisablesTwoFactorAuthenticationContract;
use Laravel\Jetstream\Contracts\EnablesTwoFactorAuthentication as EnablesTwoFactorAuthenticationContract;
use Laravel\Jetstream\Contracts\GeneratesNewRecoveryCodes as GeneratesNewRecoveryCodesContract;
use Laravel\Jetstream\Jetstream;

class JetstreamServiceProvider extends ServiceProvider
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
        $this->configurePermissions();

        Jetstream::deleteUsersUsing(DeleteUser::class);

        $this->app->singleton(EnablesTwoFactorAuthenticationContract::class, EnableTwoFactorAuthentication::class);
        $this->app->singleton(ConfirmsTwoFactorAuthenticationContract::class, ConfirmTwoFactorAuthentication::class);
        $this->app->singleton(DisablesTwoFactorAuthenticationContract::class, DisableTwoFactorAuthentication::class);
        $this->app->singleton(GeneratesNewRecoveryCodesContract::class, GenerateNewRecoveryCodes::class);

        Vite::prefetch(concurrency: 3);
    }

    /**
     * Configure the permissions that are available within the application.
     */
    protected function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::permissions([
            'create',
            'read',
            'update',
            'delete',
        ]);
    }
}
