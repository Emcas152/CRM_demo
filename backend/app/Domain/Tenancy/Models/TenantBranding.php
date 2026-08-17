<?php

namespace App\Domain\Tenancy\Models;

final class TenantBranding extends TenantOwnedModel
{
    protected $fillable = [
        'logo_path', 'light_logo_path', 'dark_logo_path', 'favicon_path',
        'primary_color', 'secondary_color', 'accent_color', 'success_color',
        'warning_color', 'error_color', 'font_family',
    ];
}
