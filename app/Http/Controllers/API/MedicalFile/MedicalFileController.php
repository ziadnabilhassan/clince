<?php

namespace App\Http\Controllers\api\MedicalFile;
use App\Http\Requests\MedicalFile\StoreMedicalFileRequest;
use App\Http\Requests\MedicalFile\UpdateMedicalFileRequest;
use App\Http\Resources\MedicalFileResource;
use App\Services\MedicalFileService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicalFileController  extends Controller
{
    use ApiResponse;

    protected MedicalFileService $MedicalFileService;

    public function __construct(MedicalFileService $MedicalFileService)
    {
        $this->MedicalFileService = $MedicalFileService;
    }

    public function index(): JsonResponse
    {

        $MedicalFiles = $this->MedicalFileService->index();

        return $this->success(MedicalFileResource::collection($MedicalFiles));
    }

    public function show(int $id): JsonResponse
    {
        $MedicalFile = $this->MedicalFileService->find($id);

        if (! $MedicalFile) {
            return $this->notFound('MedicalFile not found');
        }

        $MedicalFile = $this->MedicalFileService->find($id);

        return $this->success(new MedicalFileResource($MedicalFile));
    }

    public function store(StoreMedicalFileRequest $request): JsonResponse
    {
        $MedicalFile = $this->MedicalFileService->store($request->validated());

        return $this->created(new MedicalFileResource($MedicalFile));
    }

    public function update(UpdateMedicalFileRequest $request, int $id): JsonResponse
    {
        $MedicalFile = $this->MedicalFileService->find($id);

        if (! $MedicalFile) {
            return $this->notFound('MedicalFile not found');
        }

        $updated = $this->MedicalFileService->update($MedicalFile, $request->validated() , $request);

        return $this->success(new MedicalFileResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $MedicalFile = $this->MedicalFileService->find($id);

        if (! $MedicalFile) {
            return $this->notFound('MedicalFile not found');
        }

        $this->MedicalFileService->delete($MedicalFile);

        return $this->success(null, 'تم الحذف بنجاح');
    }
}

