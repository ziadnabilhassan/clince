<?php

use App\Http\Controllers\Admin\PlanController;

use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::prefix('websolla-db')->middleware(['auth'])->group(function () {
    Route::view('/', 'dashboard')->name('dashboard');

    // tenants
    Route::resource('tenants', TenantController::class);

    Route::get('/tenants/disable/{id}', [TenantController::class, 'disable'])->name('tenants.disable');
    Route::get('/tenants/active/{id}', [TenantController::class, 'active'])->name('tenants.active');

    Route::post('/tenants/{tenant}/subscription/change', [TenantController::class, 'changeSubscription'])->name('tenants.subscription.change');
    Route::post('/tenants/{tenant}/subscription/cancel', [TenantController::class, 'cancelSubscription'])->name('tenants.subscription.cancel');

    // plans
    Route::resource('plans', PlanController::class);


});
