<?php

namespace App\Http\Controllers\API\Appointment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Appointment\StoreAppointmentRequest;
use App\Http\Requests\Appointment\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\VisitResource;
use App\Services\AppointmentService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    use ApiResponse;

    protected AppointmentService $appointmentService;

    public function __construct(AppointmentService $appointmentService)
    {
        $this->appointmentService = $appointmentService;
    }

    public function index(): JsonResponse
    {
        $perPage = request()->input('per_page', config('app.global_paginate'));

        $filters = [
            'search' => request()->input('search'),
            'status' => request()->input('status'),
            'type' => request()->input('type'),
            'date' => request()->input('date'),
        ];

        $appointments = $this->appointmentService->index($perPage, $filters);

        return $this->paginated(AppointmentResource::collection($appointments));
    }

    public function show(int $id): JsonResponse
    {
        $appointment = $this->appointmentService->find($id);

        if (! $appointment) {
            return $this->notFound('Appointment not found');
        }

        $appointment = $this->appointmentService->show($id);

        return $this->success(new AppointmentResource($appointment));
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $appointment = $this->appointmentService->store($request->validated());

        return $this->created(new AppointmentResource($appointment));
    }

    public function update(UpdateAppointmentRequest $request, int $id): JsonResponse
    {
        $appointment = $this->appointmentService->find($id);

        if (! $appointment) {
            return $this->notFound('Appointment not found');
        }

        $updated = $this->appointmentService->update($appointment, $request->validated());

        return $this->success(new AppointmentResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $appointment = $this->appointmentService->find($id);

        if (! $appointment) {
            return $this->notFound('Appointment not found');
        }

        $this->appointmentService->delete($appointment);

        return $this->success(null, 'تم الحذف بنجاح');
    }

    public function convertToVisit(int $id , Request $request): JsonResponse
    {
        $appointment = $this->appointmentService->find($id);

        if (!$appointment) {
            return $this->notFound('Appointment not found');
        }

        try {
            $visit = $this->appointmentService->convertToVisit($appointment, $request->price);

            return $this->success(
                new VisitResource($visit), 
                'تم تحويل الموعد إلى كشف بنجاح'
            );
        } catch (\Exception $e) {
            return $this->error('Failed to convert appointment to visit: ' . $e->getMessage());
        }
    }
}
