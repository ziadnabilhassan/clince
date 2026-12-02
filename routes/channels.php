<?php

use Illuminate\Support\Facades\Broadcast;

// Since users don't have tenant_id column,
// we just verify the user is authenticated in the current tenant's DB
Broadcast::channel('tenant.{tenantId}.visits', function ($user, $tenantId) {
    return auth()->check();
});
