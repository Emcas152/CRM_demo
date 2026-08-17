<?php

namespace App\Domain\Branch\Models;

use App\Domain\Staff\Models\StaffMembership;
use App\Domain\Tenancy\Models\TenantOwnedModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Branch extends TenantOwnedModel
{
    use SoftDeletes;

    protected $attributes = ['is_active' => true];

    protected $fillable = [
        'name', 'code', 'timezone', 'email', 'phone', 'address_line', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function staffMemberships(): HasMany
    {
        return $this->hasMany(StaffMembership::class, 'home_branch_id');
    }
}
