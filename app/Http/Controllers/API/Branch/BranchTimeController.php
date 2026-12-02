<?php

namespace App\Http\Controllers\API\Branch;

use App\Http\Controllers\Controller;
use App\Http\Requests\BranchTime\StoreBranchTimeRequest;
use App\Http\Requests\BranchTime\UpdateBranchTimeRequest;
use App\Http\Resources\BranchTimeResource;
use App\Services\BranchTimeService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class BranchTimeController extends Controller
{
    use ApiResponse;

    protected BranchTimeService $branchTimeService;

    public function __construct(BranchTimeService $branchTimeService)
    {
        $this->branchTimeService = $branchTimeService;
    }

    public function index(): JsonResponse
    {
        $times = $this->branchTimeService->index();

        return $this->success(BranchTimeResource::collection($times));
    }

    public function show(int $id): JsonResponse
    {
        $time = $this->branchTimeService->find($id);

        if (! $time) {
            return $this->notFound('not found');
        }

        return $this->success(new BranchTimeResource($time));
    }

    public function store(StoreBranchTimeRequest $request): JsonResponse
    {
        $time = $this->branchTimeService->store($request->validated());

        return $this->created(new BranchTimeResource($time));
    }

    public function update(UpdateBranchTimeRequest $request, int $id): JsonResponse
    {
        $time = $this->branchTimeService->find($id);

        if (! $time) {
            return $this->notFound('not found');
        }

        $updated = $this->branchTimeService->update($time, $request->validated());

        return $this->success(new BranchTimeResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $time = $this->branchTimeService->find($id);

        if (! $time) {
            return $this->notFound('not found');
        }

        $this->branchTimeService->delete($time);

        return $this->success(null, 'تم الحذف بنجاح');
    }
}
