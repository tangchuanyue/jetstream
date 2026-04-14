<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication as FortifyEnableTwoFactorAuthentication;
use Laravel\Jetstream\Contracts\EnablesTwoFactorAuthentication as EnablesTwoFactorAuthenticationContract;

class EnableTwoFactorAuthentication implements EnablesTwoFactorAuthenticationContract
{
    /**
     * Enable two factor authentication for the user.
     */
    public function enable(User $user): void
    {
        app(FortifyEnableTwoFactorAuthentication::class)($user);
    }
}
