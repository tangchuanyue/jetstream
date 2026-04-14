<?php

namespace Laravel\Jetstream\Contracts;

interface EnablesTwoFactorAuthentication
{
    public function enable($user);
}
