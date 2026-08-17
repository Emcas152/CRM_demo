<?php

namespace App\Domain\Tenancy\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Staff\Models\StaffMembership;
use App\Domain\Tenancy\Enums\TenantStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Tenant extends Model
{
    use HasUlids, SoftDeletes;

    protected $attributes = [
        'status' => 'trial',
        'timezone' => 'America/Guatemala',
        'currency' => 'GTQ',
        'country_code' => 'GT',
        'locale' => 'es',
    ];

    protected $fillable = [
        'legal_name', 'trade_name', 'slug', 'tax_identifier', 'status',
        'timezone', 'currency', 'country_code', 'locale',
    ];

    protected function casts(): array
    {
        return [
            'status' => TenantStatus::class,
            'suspended_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
        ];
    }

    public function domains(): HasMany
    {
        return $this->hasMany(TenantDomain::class);
    }

    public function branding(): HasOne
    {
        return $this->hasOne(TenantBranding::class);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function staffMemberships(): HasMany
    {
        return $this->hasMany(StaffMembership::class);
    }
}
