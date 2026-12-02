<?php

namespace App\Http\Controllers\API\Prescription;

use App\Http\Controllers\Controller;
use App\Http\Requests\Prescription\StorePrescriptionItemRequest;
use App\Http\Requests\Prescription\UpdatePrescriptionItemRequest;
use App\Http\Resources\PrescriptionItemResource;
use App\Services\PrescriptionItemService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class PrescriptionItemController extends Controller
{
    use ApiResponse;

    protected PrescriptionItemService $service;

    public function __construct(PrescriptionItemService $service)
    {
        $this->service = $service;
    }

    public function store(StorePrescriptionItemRequest $request, int $prescriptionId): JsonResponse
    {
        $items = $this->service->storeMany($prescriptionId, $request->validated()['items']);

        return $this->created(PrescriptionItemResource::collection($items));
    }

    public function update(UpdatePrescriptionItemRequest $request, int $prescriptionId, int $itemId): JsonResponse
    {
        $item = $this->service->update($itemId, $request->validated());

        return $this->success(new PrescriptionItemResource($item));
    }

    public function destroy(int $prescriptionId, int $itemId): JsonResponse
    {
        $deleted = $this->service->deleteFromPrescription($prescriptionId, $itemId);

        if (! $deleted) {
            return $this->notFound('الدواء غير موجود أو لا ينتمي لهذه الوصفة');
        }

        return $this->success(null, 'تم حذف الدواء بنجاح');
    }
}
