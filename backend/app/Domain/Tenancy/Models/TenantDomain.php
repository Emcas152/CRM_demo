<?php

namespace App\Domain\Tenancy\Models;

final class TenantDomain extends TenantOwnedModel
{
    protected $attributes = ['is_primary' => false];

    protected $fillable = ['host', 'is_primary', 'verified_at'];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean', 'verified_at' => 'immutable_datetime'];
    }
}
