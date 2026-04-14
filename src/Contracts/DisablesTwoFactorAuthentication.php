<?php

namespace Laravel\Jetstream\Contracts;

interface DisablesTwoFactorAuthentication
{
    public function disable($user);
}
