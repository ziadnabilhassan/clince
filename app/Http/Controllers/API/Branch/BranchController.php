<?php

namespace App\Http\Controllers\API\Branch;

use App\Http\Controllers\Controller;
use App\Http\Requests\Branch\StoreBranchRequest;
use App\Http\Requests\Branch\UpdateBranchRequest;
use App\Http\Resources\BranchResource;
use App\Services\BranchService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class BranchController extends Controller
{
    use ApiResponse;

    protected BranchService $branchService;

    public function __construct(BranchService $branchService)
    {
        $this->branchService = $branchService;
    }

    public function index(): JsonResponse
    {
        $branches = $this->branchService->index();

        return $this->success(BranchResource::collection($branches));
    }

    public function show(int $id): JsonResponse
    {
        $branch = $this->branchService->find($id);

        if (! $branch) {
            return $this->notFound('Branch not found');
        }

        $branch = $this->branchService->show($id);

        return $this->success(new BranchResource($branch));
    }

    public function store(StoreBranchRequest $request): JsonResponse
    {
        $branch = $this->branchService->store($request->validated());

        return $this->created(new BranchResource($branch));
    }

    public function update(UpdateBranchRequest $request, int $id)
    {
        $branch = $this->branchService->find($id);

        if (! $branch) {
            return $this->notFound('Branch not found');
        }

        $updated = $this->branchService->update($branch, $request->validated());

        return $this->success(new BranchResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $branch = $this->branchService->find($id);

        if (! $branch) {
            return $this->notFound('Branch not found');
        }

        $this->branchService->delete($branch);

        return $this->success(null, 'تم الحذف بنجاح');
    }

    public function switchBranch(int $id): JsonResponse
    {
        if ($id == 0) {
            auth()->user()->update([
                'branch_id' => null,
            ]);

            return $this->success(null, 'تم التبديل بنجاح');
        }

        $branch = $this->branchService->switchBranch($id);

        if (! $branch) {
            return $this->notFound('Branch not found');
        }

        return $this->success(
            new BranchResource($branch),
            'Branch switched successfully'
        );
    }
}
