<?php

namespace Laravel\Jetstream\Contracts;

interface ConfirmsTwoFactorAuthentication
{
    public function confirm($user, $code);
}
