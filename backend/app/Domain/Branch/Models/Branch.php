<?php

namespace App\Domain\Branch\Models;

use App\Domain\Staff\Models\StaffMembership;
use App\Domain\Tenancy\Models\Tenant;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Branch extends Model
{
    use HasUlids, SoftDeletes;

    protected $attributes = ['is_active' => true];

    protected $fillable = [
        'name', 'code', 'timezone', 'email', 'phone', 'address_line', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function staffMemberships(): HasMany
    {
        return $this->hasMany(StaffMembership::class, 'home_branch_id');
    }
}
