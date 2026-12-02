<?php

namespace App\Http\Controllers\api\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\UpdateDoctorRequest;
use App\Http\Resources\DoctorResource;
use App\Services\DoctorService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class DoctorController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    protected DoctorService $Doctorservice;

    public function __construct(DoctorService $Doctorservice)
    {
        $this->Doctorservice = $Doctorservice;
    }

    public function index(): JsonResponse
    {
        $Doctores = $this->Doctorservice->index();

        return $this->success(DoctorResource::collection($Doctores));
    }

    public function show(int $id): JsonResponse
    {
        $Doctor = $this->Doctorservice->find($id);

        if (! $Doctor) {
            return $this->notFound('Doctor not found');
        }

        return $this->success(new DoctorResource($Doctor));
    }

    // public function store(StoreDoctorRequest $request): JsonResponse
    // {

    //     $Doctor = $this->Doctorservice->store($request->validated());

    //     return $this->created(new DoctorResource($Doctor));
    // }

    public function update(UpdateDoctorRequest $request, int $id)
    {
        $Doctor = $this->Doctorservice->find($id);

        if (! $Doctor) {
            return $this->notFound('Doctor not found');
        }

        $updated = $this->Doctorservice->update($Doctor, $request->validated());

        return $this->success(new DoctorResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $Doctor = $this->Doctorservice->find($id);

        if (! $Doctor) {
            return $this->notFound('Doctor not found');
        }
        $user = $Doctor->user;
        $user->delete();
        $this->Doctorservice->delete($Doctor);

        return $this->success(null, 'تم الحذف بنجاح');
    }
}
