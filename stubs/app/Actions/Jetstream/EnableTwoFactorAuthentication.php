<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Laravel\Fortify\Features;
use Laravel\Jetstream\Contracts\EnablesTwoFactorAuthentication;

class EnableTwoFactorAuthentication implements EnablesTwoFactorAuthentication
{
    /**
     * Enable two factor authentication for the user.
     */
    public function enable(User $user): void
    {
        $user->forceFill([
            'two_factor_secret' => encrypt($this->generateSecretKey()),
            'two_factor_recovery_codes' => encrypt(json_encode([])),
        ])->save();
    }

    /**
     * Generate a new secret key for the user.
     *
     * @return string
     */
    protected function generateSecretKey(): string
    {
        $key = '';
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

        for ($i = 0; $i < 32; $i++) {
            $key .= $chars[random_int(0, 31)];
        }

        return $key;
    }
}
