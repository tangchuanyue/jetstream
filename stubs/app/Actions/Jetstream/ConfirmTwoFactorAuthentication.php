<?php

namespace App\Actions\Jetstream;

use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication as FortifyConfirmTwoFactorAuthentication;
use Laravel\Jetstream\Contracts\ConfirmsTwoFactorAuthentication;

class ConfirmTwoFactorAuthentication implements ConfirmsTwoFactorAuthentication
{
    public function __construct(
        protected FortifyConfirmTwoFactorAuthentication $confirmAction
    ) {}

    public function confirm($user, $code): void
    {
        $this->confirmAction($user, $code);
    }
}
