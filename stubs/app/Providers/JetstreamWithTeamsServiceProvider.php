<?php

namespace App\Providers;

use App\Actions\Jetstream\AddTeamMember;
use App\Actions\Jetstream\ConfirmTwoFactorAuthentication;
use App\Actions\Jetstream\CreateTeam;
use App\Actions\Jetstream\DeleteTeam;
use App\Actions\Jetstream\DeleteUser;
use App\Actions\Jetstream\DisableTwoFactorAuthentication;
use App\Actions\Jetstream\EnableTwoFactorAuthentication;
use App\Actions\Jetstream\GenerateNewRecoveryCodes;
use App\Actions\Jetstream\InviteTeamMember;
use App\Actions\Jetstream\RemoveTeamMember;
use App\Actions\Jetstream\UpdateTeamName;
use Illuminate\Support\ServiceProvider;
use Laravel\Jetstream\Contracts\ConfirmsTwoFactorAuthentication as ConfirmsTwoFactorAuthenticationContract;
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

        Jetstream::createTeamsUsing(CreateTeam::class);
        Jetstream::updateTeamNamesUsing(UpdateTeamName::class);
        Jetstream::addTeamMembersUsing(AddTeamMember::class);
        Jetstream::inviteTeamMembersUsing(InviteTeamMember::class);
        Jetstream::removeTeamMembersUsing(RemoveTeamMember::class);
        Jetstream::deleteTeamsUsing(DeleteTeam::class);
        Jetstream::deleteUsersUsing(DeleteUser::class);

        $this->app->singleton(EnablesTwoFactorAuthenticationContract::class, EnableTwoFactorAuthentication::class);
        $this->app->singleton(ConfirmsTwoFactorAuthenticationContract::class, ConfirmTwoFactorAuthentication::class);
        $this->app->singleton(DisablesTwoFactorAuthenticationContract::class, DisableTwoFactorAuthentication::class);
        $this->app->singleton(GeneratesNewRecoveryCodesContract::class, GenerateNewRecoveryCodes::class);
    }

    /**
     * Configure the roles and permissions that are available within the application.
     */
    protected function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::role('admin', 'Administrator', [
            'create',
            'read',
            'update',
            'delete',
        ])->description('Administrator users can perform any action.');

        Jetstream::role('editor', 'Editor', [
            'read',
            'create',
            'update',
        ])->description('Editor users have the ability to read, create, and update.');
    }
}
