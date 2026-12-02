<?php

namespace App\Http\Controllers\API\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\StorePatientRequest;
use App\Http\Requests\Patient\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Services\PatientService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class PatientController extends Controller
{
    use ApiResponse;

    protected PatientService $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }

    public function index(): JsonResponse
    {
        $patients = $this->patientService->index();

        return $this->success(PatientResource::collection($patients));
    }

    public function show(int $id): JsonResponse
    {
        $patient = $this->patientService->find($id);

        if (! $patient) {
            return $this->notFound('Patient not found');
        }

        $patient = $this->patientService->show($id);

        return $this->success(new PatientResource($patient));
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $patient = $this->patientService->store($request->validated());

        return $this->created(new PatientResource($patient));
    }

    public function update(UpdatePatientRequest $request, int $id): JsonResponse
    {
        $patient = $this->patientService->find($id);

        if (! $patient) {
            return $this->notFound('Patient not found');
        }

        $updated = $this->patientService->update($patient, $request->validated());

        return $this->success(new PatientResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $patient = $this->patientService->find($id);

        if (! $patient) {
            return $this->notFound('Patient not found');
        }

        $this->patientService->delete($patient);

        return $this->success(null, 'تم الحذف بنجاح');
    }
}
