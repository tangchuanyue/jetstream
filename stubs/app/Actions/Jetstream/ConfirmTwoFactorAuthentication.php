<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication as FortifyConfirmTwoFactorAuthentication;
use Laravel\Jetstream\Contracts\ConfirmsTwoFactorAuthentication as ConfirmsTwoFactorAuthenticationContract;

class ConfirmTwoFactorAuthentication implements ConfirmsTwoFactorAuthenticationContract
{
    /**
     * Confirm two factor authentication for the user.
     */
    public function confirm(User $user, string $code): void
    {
        app(FortifyConfirmTwoFactorAuthentication::class)($user, $code);
    }
}
