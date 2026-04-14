<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Laravel\Jetstream\Contracts\DisablesTwoFactorAuthentication;

class DisableTwoFactorAuthentication implements DisablesTwoFactorAuthentication
{
    /**
     * Disable two factor authentication for the user.
     */
    public function disable(User $user): void
    {
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();
    }
}
