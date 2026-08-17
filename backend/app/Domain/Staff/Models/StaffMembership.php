<?php

namespace App\Domain\Staff\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Staff\Enums\MembershipStatus;
use App\Domain\Tenancy\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class StaffMembership extends Model
{
    use HasUlids;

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

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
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
