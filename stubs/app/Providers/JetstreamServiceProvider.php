<?php

namespace App\Providers;

use App\Actions\Jetstream\ConfirmTwoFactorAuthentication;
use App\Actions\Jetstream\DeleteUser;
use App\Actions\Jetstream\DisableTwoFactorAuthentication;
use App\Actions\Jetstream\EnableTwoFactorAuthentication;
use App\Actions\Jetstream\GenerateNewTwoFactorAuthenticationRecoveryCodes;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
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
        Jetstream::enableTwoFactorAuthenticationUsing(EnableTwoFactorAuthentication::class);
        Jetstream::confirmTwoFactorAuthenticationUsing(ConfirmTwoFactorAuthentication::class);
        Jetstream::disableTwoFactorAuthenticationUsing(DisableTwoFactorAuthentication::class);
        Jetstream::generateNewTwoFactorAuthenticationRecoveryCodesUsing(GenerateNewTwoFactorAuthenticationRecoveryCodes::class);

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
