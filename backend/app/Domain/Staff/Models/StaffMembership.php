<?php

namespace App\Domain\Staff\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Staff\Enums\MembershipStatus;
use App\Domain\Tenancy\Models\TenantOwnedModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class StaffMembership extends TenantOwnedModel
{
    protected $attributes = ['status' => 'invited'];

    protected $fillable = ['status', 'job_title', 'invited_at', 'joined_at'];

    protected function casts(): array
    {
        return [
            'status' => MembershipStatus::class,
            'invited_at' => 'immutable_datetime',
            'joined_at' => 'immutable_datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function homeBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'home_branch_id');
    }
}
