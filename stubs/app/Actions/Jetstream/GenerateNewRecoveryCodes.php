<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Laravel\Jetstream\Contracts\GeneratesNewRecoveryCodes;

class GenerateNewRecoveryCodes implements GeneratesNewRecoveryCodes
{
    /**
     * Generate new recovery codes for the user.
     */
    public function generate(User $user): void
    {
        $user->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($this->generateRecoveryCodes())),
        ])->save();
    }

    /**
     * Generate a fresh set of recovery codes.
     *
     * @return array<int, string>
     */
    protected function generateRecoveryCodes(): array
    {
        $codes = [];

        for ($i = 0; $i < 8; $i++) {
            $codes[] = bin2hex(random_bytes(4));
        }

        return $codes;
    }
}
