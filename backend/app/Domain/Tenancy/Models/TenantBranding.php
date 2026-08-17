<?php

namespace App\Domain\Tenancy\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class TenantBranding extends Model
{
    use HasUlids;

    protected $fillable = [
        'logo_path', 'light_logo_path', 'dark_logo_path', 'favicon_path',
        'primary_color', 'secondary_color', 'accent_color', 'success_color',
        'warning_color', 'error_color', 'font_family',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
