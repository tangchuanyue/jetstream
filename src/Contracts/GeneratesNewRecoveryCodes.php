<?php

namespace Laravel\Jetstream\Contracts;

interface GeneratesNewRecoveryCodes
{
    public function generate($user);
}
