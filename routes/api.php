<?php

use App\Http\Controllers\API\Analysis\AnalysisController;
use App\Http\Controllers\API\Appointment\AppointmentController;
use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\Branch\BranchController;
use App\Http\Controllers\API\Branch\BranchTimeController;
use App\Http\Controllers\API\CalenderController;
use App\Http\Controllers\API\Doctor\DoctorController;
use App\Http\Controllers\API\MedicalFile\MedicalFileController;
use App\Http\Controllers\API\MedicalHistory\MedicalHistoryController;
use App\Http\Controllers\API\Patient\PatientController;
use App\Http\Controllers\API\Prescription\PrescriptionController;
use App\Http\Controllers\API\Prescription\PrescriptionItemController;
use App\Http\Controllers\API\User\UserController;
use App\Http\Controllers\API\Visit\VisitController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyBySubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant API Routes
|--------------------------------------------------------------------------
*/

Route::middleware([InitializeTenancyBySubdomain::class, PreventAccessFromCentralDomains::class])->group(function () {

    // test route
    Route::get('/test', function () {
        return response()->json([
            'data' => App\Models\Visit::with('patient')->get(),
        ]);
    });

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/token/refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::delete('/logout', [AuthController::class, 'logout']);

        Route::apiResource('branches', BranchController::class);
        Route::post('branches/{branch}/switch', [BranchController::class, 'switchBranch']);
        Route::apiResource('branch-times', BranchTimeController::class);

        Route::apiResource('users', UserController::class);

        Route::apiResource('doctors', DoctorController::class);
        Route::apiResource('patients', PatientController::class);
        Route::apiResource('medicalhistorys', MedicalHistoryController::class);
        Route::apiResource('medicalfiles', MedicalFileController::class);

        Route::apiResource('appointments', AppointmentController::class);
        Route::post('appointments/{appointment}/convert-to-visit', [AppointmentController::class, 'convertToVisit']);

        Route::apiResource('visits', VisitController::class);
        Route::put('visits/updatestatus/{visit}', [VisitController::class, 'updatestatus']);

        Route::apiResource('prescriptions', PrescriptionController::class);
        // Prescription Items Management
        Route::post('prescriptions/{prescription}/items', [PrescriptionItemController::class, 'store']);
        Route::put('prescriptions/{prescription}/items/{item}', [PrescriptionItemController::class, 'update']);
        Route::delete('prescriptions/{prescription}/items/{item}', [PrescriptionItemController::class, 'destroy']);

        // Calendar Endpoint
        Route::get('calendar/appointments', [CalenderController::class, 'appointment']);
        Route::get('calendar/visits', [CalenderController::class, 'visit']);

        // Analysis Endpoint
        Route::get('analysis', [AnalysisController::class, 'index']);
    });
});
