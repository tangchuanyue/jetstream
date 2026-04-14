<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Illuminate\Validation\ValidationException;
use Laravel\Jetstream\Contracts\ConfirmsTwoFactorAuthentication;

class ConfirmTwoFactorAuthentication implements ConfirmsTwoFactorAuthentication
{
    /**
     * Confirm two factor authentication for the user.
     */
    public function confirm(User $user, string $code): void
    {
        if (! $this->verifyCode($user, $code)) {
            throw ValidationException::withMessages([
                'code' => [__('The provided two factor authentication code was invalid.')],
            ])->errorBag('confirmTwoFactorAuthentication');
        }

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => encrypt(json_encode($this->generateRecoveryCodes())),
        ])->save();
    }

    /**
     * Verify the given code for the user.
     *
     * @param  \App\Models\User  $user
     * @param  string  $code
     * @return bool
     */
    protected function verifyCode(User $user, string $code): bool
    {
        $secret = decrypt($user->two_factor_secret);

        return $this->verifyTOTP($secret, $code);
    }

    /**
     * Verify a TOTP code against a secret.
     *
     * @param  string  $secret
     * @param  string  $code
     * @return bool
     */
    protected function verifyTOTP(string $secret, string $code): bool
    {
        $timeSlice = floor(time() / 30);

        // Check current, previous and next time windows
        for ($i = -1; $i <= 1; $i++) {
            $calculatedCode = $this->getTOTPCode($secret, $timeSlice + $i);

            if (hash_equals($calculatedCode, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate a TOTP code for the given secret and time slice.
     *
     * @param  string  $secret
     * @param  int  $timeSlice
     * @return string
     */
    protected function getTOTPCode(string $secret, int $timeSlice): string
    {
        $secret = $this->base32Decode($secret);
        $time = pack('N*', 0) . pack('N*', $timeSlice);

        $hm = hash_hmac('sha1', $time, $secret, true);
        $offset = ord($hm[19]) & 0x0F;

        $code = (
            ((ord($hm[$offset]) & 0x7F) << 24) |
            ((ord($hm[$offset + 1]) & 0xFF) << 16) |
            ((ord($hm[$offset + 2]) & 0xFF) << 8) |
            (ord($hm[$offset + 3]) & 0xFF)
        ) % 1000000;

        return str_pad((string) $code, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Decode a base32 string.
     *
     * @param  string  $input
     * @return string
     */
    protected function base32Decode(string $input): string
    {
        $map = [
            'A' => 0, 'B' => 1, 'C' => 2, 'D' => 3, 'E' => 4, 'F' => 5, 'G' => 6, 'H' => 7,
            'I' => 8, 'J' => 9, 'K' => 10, 'L' => 11, 'M' => 12, 'N' => 13, 'O' => 14, 'P' => 15,
            'Q' => 16, 'R' => 17, 'S' => 18, 'T' => 19, 'U' => 20, 'V' => 21, 'W' => 22, 'X' => 23,
            'Y' => 24, 'Z' => 25, '2' => 26, '3' => 27, '4' => 28, '5' => 29, '6' => 30, '7' => 31,
        ];

        $input = strtoupper($input);
        $output = '';
        $buffer = 0;
        $bufferSize = 0;

        for ($i = 0; $i < strlen($input); $i++) {
            $char = $input[$i];

            if (! isset($map[$char])) {
                continue;
            }

            $buffer = ($buffer << 5) | $map[$char];
            $bufferSize += 5;

            if ($bufferSize >= 8) {
                $bufferSize -= 8;
                $output .= chr(($buffer >> $bufferSize) & 0xFF);
            }
        }

        return $output;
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
