<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication as FortifyDisableTwoFactorAuthentication;
use Laravel\Jetstream\Contracts\DisablesTwoFactorAuthentication as DisablesTwoFactorAuthenticationContract;

class DisableTwoFactorAuthentication implements DisablesTwoFactorAuthenticationContract
{
    /**
     * Disable two factor authentication for the user.
     */
    public function disable(User $user): void
    {
        app(FortifyDisableTwoFactorAuthentication::class)($user);
    }
}
