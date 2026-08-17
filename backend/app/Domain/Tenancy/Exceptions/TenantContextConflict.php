<?php

namespace App\Domain\Tenancy\Exceptions;

use LogicException;

final class TenantContextConflict extends LogicException
{
    public function __construct()
    {
        parent::__construct('The tenant context cannot be changed after initialization.');
    }
}
