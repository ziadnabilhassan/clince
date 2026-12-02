<?php

namespace App\Http\Controllers\api\MedicalHistory;

use App\Http\Requests\MedicalHistory\StoreMedicalHistoryRequest;
use App\Http\Requests\MedicalHistory\UpdateMedicalHistoryRequest;
use App\Http\Resources\MedicalHistoryResource;
use App\Services\MedicalHistoryService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicalHistoryController extends Controller
{
    use ApiResponse;

    protected MedicalHistoryService $MedicalHistoryService;

    public function __construct(MedicalHistoryService $MedicalHistoryService)
    {
        $this->MedicalHistoryService = $MedicalHistoryService;
    }

    public function index(Request $request): JsonResponse
    {

        $patientId = $request->query('patient_id');

        if ($patientId) {
            $MedicalHistorys = $this->MedicalHistoryService->getByPatientId($patientId);
        } else {
            $MedicalHistorys = $this->MedicalHistoryService->index();
        }

        return $this->success(
            MedicalHistoryResource::collection($MedicalHistorys)
        );
    }

    public function show(int $id): JsonResponse
    {
        $MedicalHistory = $this->MedicalHistoryService->find($id);

        if (! $MedicalHistory) {
            return $this->notFound('MedicalHistory not found');
        }

        return $this->success(
            new MedicalHistoryResource($MedicalHistory)
        );
    }

    public function store(StoreMedicalHistoryRequest $request): JsonResponse
    {
        $MedicalHistory = $this->MedicalHistoryService->store($request->validated());

        return $this->created(new MedicalHistoryResource($MedicalHistory));
    }

    public function update(UpdateMedicalHistoryRequest $request, int $id): JsonResponse
    {
        $MedicalHistory = $this->MedicalHistoryService->find($id);

        if (! $MedicalHistory) {
            return $this->notFound('MedicalHistory not found');
        }

        $updated = $this->MedicalHistoryService->update(
            $MedicalHistory,
            $request->validated(),
            $request
        );

        return $this->success(new MedicalHistoryResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $MedicalHistory = $this->MedicalHistoryService->find($id);

        if (! $MedicalHistory) {
            return $this->notFound('MedicalHistory not found');
        }

        $this->MedicalHistoryService->delete($MedicalHistory);

        return $this->success(null, 'تم الحذف بنجاح');
    }
}
