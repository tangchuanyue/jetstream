<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes as FortifyGenerateNewRecoveryCodes;
use Laravel\Jetstream\Contracts\GeneratesNewTwoFactorAuthenticationRecoveryCodes as GeneratesNewTwoFactorAuthenticationRecoveryCodesContract;

class GenerateNewTwoFactorAuthenticationRecoveryCodes implements GeneratesNewTwoFactorAuthenticationRecoveryCodesContract
{
    /**
     * Generate new recovery codes for the user.
     */
    public function generate(User $user): void
    {
        app(FortifyGenerateNewRecoveryCodes::class)($user);
    }
}
