<?php

namespace App\Http\Controllers\API\Prescription;

use App\Http\Controllers\Controller;
use App\Http\Requests\Prescription\StorePrescriptionRequest;
use App\Http\Requests\Prescription\UpdatePrescriptionRequest;
use App\Http\Resources\PrescriptionResource;
use App\Services\PrescriptionService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class PrescriptionController extends Controller
{
    use ApiResponse;

    protected PrescriptionService $prescriptionService;

    public function __construct(PrescriptionService $prescriptionService)
    {
        $this->prescriptionService = $prescriptionService;
    }

    public function index(): JsonResponse
    {
        $prescriptions = $this->prescriptionService->index();

        return $this->success(PrescriptionResource::collection($prescriptions));
    }

    public function show(int $id): JsonResponse
    {
        $prescription = $this->prescriptionService->find($id);

        if (! $prescription) {
            return $this->notFound('Prescription not found');
        }

        $prescription = $this->prescriptionService->show($id);

        return $this->success(new PrescriptionResource($prescription));
    }

    public function store(StorePrescriptionRequest $request): JsonResponse
    {
        $prescription = $this->prescriptionService->store($request->validated());

        return $this->created(new PrescriptionResource($prescription));
    }

    public function update(UpdatePrescriptionRequest $request, int $id): JsonResponse
    {
        $prescription = $this->prescriptionService->find($id);

        if (! $prescription) {
            return $this->notFound('Prescription not found');
        }

        $updated = $this->prescriptionService->update($prescription, $request->validated());

        return $this->success(new PrescriptionResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $prescription = $this->prescriptionService->find($id);

        if (! $prescription) {
            return $this->notFound('Prescription not found');
        }

        $this->prescriptionService->delete($prescription);

        return $this->success(null, 'تم الحذف بنجاح');
    }
}
