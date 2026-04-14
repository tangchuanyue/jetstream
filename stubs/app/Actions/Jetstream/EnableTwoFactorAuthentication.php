<?php

namespace App\Actions\Jetstream;

use Laravel\Fortify\Actions\EnableTwoFactorAuthentication as FortifyEnableTwoFactorAuthentication;
use Laravel\Jetstream\Contracts\EnablesTwoFactorAuthentication;

class EnableTwoFactorAuthentication implements EnablesTwoFactorAuthentication
{
    public function __construct(
        protected FortifyEnableTwoFactorAuthentication $enableAction
    ) {}

    public function enable($user): void
    {
        $this->enableAction($user);
    }
}
