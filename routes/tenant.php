<?php

use App\Models\MedicalFile;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\InitializeTenancyBySubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Broadcast::routes([
    'prefix' => 'api',
    'middleware' => [
        InitializeTenancyBySubdomain::class,
        PreventAccessFromCentralDomains::class,
        'auth:api',
    ],
]);
/*
|--------------------------------------------------------------------------
| Tenant API Routes
|--------------------------------------------------------------------------
| All API calls for tenants (clinics) should go here.
*/

Route::middleware([
    'web',                                    // Laravel's default API middleware (throttle, etc.)
    InitializeTenancyByDomain::class,         // Identifies the tenant from subdomain
    PreventAccessFromCentralDomains::class,   // Security: blocks central domains
])->group(function () {

    Route::middleware([
        'web',
        InitializeTenancyByDomain::class,
        PreventAccessFromCentralDomains::class,
    ])->group(function () {

        Route::get('/medical-file/{id}', function ($id) {

            $file = MedicalFile::findOrFail($id);

            return Storage::disk('public')->response($file->file_path);
        });

    });
});
