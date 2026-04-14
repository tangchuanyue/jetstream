<?php

namespace App\Actions\Jetstream;

use Laravel\Fortify\Actions\DisableTwoFactorAuthentication as FortifyDisableTwoFactorAuthentication;
use Laravel\Jetstream\Contracts\DisablesTwoFactorAuthentication;

class DisableTwoFactorAuthentication implements DisablesTwoFactorAuthentication
{
    public function __construct(
        protected FortifyDisableTwoFactorAuthentication $disableAction
    ) {}

    public function disable($user): void
    {
        $this->disableAction($user);
    }
}
