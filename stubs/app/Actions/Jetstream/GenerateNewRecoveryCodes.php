<?php

namespace App\Actions\Jetstream;

use Laravel\Fortify\Actions\GenerateNewRecoveryCodes as FortifyGenerateNewRecoveryCodes;
use Laravel\Jetstream\Contracts\GeneratesNewRecoveryCodes;

class GenerateNewRecoveryCodes implements GeneratesNewRecoveryCodes
{
    public function __construct(
        protected FortifyGenerateNewRecoveryCodes $generateAction
    ) {}

    public function generate($user): void
    {
        $this->generateAction($user);
    }
}
