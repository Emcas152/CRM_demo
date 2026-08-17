<?php

return [
    'base_domain' => env('TENANCY_BASE_DOMAIN', 'crm.test'),
    'header' => 'X-Tenant',
    'allowed_statuses' => ['trial', 'active'],
];
