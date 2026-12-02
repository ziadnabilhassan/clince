<?php

namespace App\Http\Controllers\API\Visit;

use App\Http\Controllers\Controller;
use App\Http\Requests\Visit\StoreVisitRequest;
use App\Http\Requests\Visit\UpdateVisitRequest;
use App\Http\Requests\Visit\UpdateVisitStatusRequest;
use App\Http\Resources\VisitResource;
use App\Services\VisitService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class VisitController extends Controller
{
    use ApiResponse;

    protected VisitService $visitService;

    public function __construct(VisitService $visitService)
    {
        $this->visitService = $visitService;
    }

    public function index(): JsonResponse
    {
        $perPage = request()->input('per_page', config('app.global_paginate'));

        $filters = [
            'search' => request()->input('search'),
            'type' => request()->input('type'),
            'date' => request()->input('date'),
        ];

        $visits = $this->visitService->index($perPage, $filters);

        return $this->paginated(VisitResource::collection($visits));
    }

    public function show(int $id): JsonResponse
    {
        $visit = $this->visitService->find($id);

        if (! $visit) {
            return $this->notFound('Visit not found');
        }

        $visit = $this->visitService->show($id);

        return $this->success(new VisitResource($visit));
    }

    public function store(StoreVisitRequest $request): JsonResponse
    {
        $visit = $this->visitService->store($request->validated());

        return $this->created(new VisitResource($visit));
    }

    public function update(UpdateVisitRequest $request, int $id): JsonResponse
    {
        $visit = $this->visitService->find($id);

        if (! $visit) {
            return $this->notFound('Visit not found');
        }

        $updated = $this->visitService->update($visit, $request->validated());

        return $this->success(new VisitResource($updated));
    }

    public function updateStatus(UpdateVisitStatusRequest $request, int $id): JsonResponse
    {
        $visit = $this->visitService->find($id);
        if (! $visit) {
            return $this->notFound('Visit not found');
        }

        $updated = $this->visitService->updatestatus(
            $visit,
            $request->validated()
        );

        return $this->success(new VisitResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $visit = $this->visitService->find($id);

        if (! $visit) {
            return $this->notFound('Visit not found');
        }

        $this->visitService->delete($visit);

        return $this->success(null, 'تم الحذف بنجاح');
    }
}
