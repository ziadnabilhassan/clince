<?php

namespace App\Http\Controllers\API\User;

use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Http\Requests\Doctor\StoreDoctorRequest;
use App\Http\Requests\Doctor\UpdateDoctorRequest;
use App\Http\Resources\DoctorResource;
use App\Services\DoctorService;
use App\Services\UserService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    protected UserService $userservice;
    protected DoctorService $Doctorservice;

    public function __construct(UserService $userservice, DoctorService $Doctorservice)
    {
        $this->userservice = $userservice;
        $this->Doctorservice = $Doctorservice;
    }



    public function index(): JsonResponse
    {
        $Useres = $this->userservice->index();

        return $this->success(UserResource::collection($Useres));
    }

    public function show(int $id): JsonResponse
    {
        $User = $this->userservice->find($id);

        if (! $User) {
            return $this->notFound('User not found');
        }

        return $this->success(new UserResource($User));
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = $this->userservice->store($data);


        if (isset($data['role'])) {
            $user->assignRole($data['role']);
        }


        if (($data['role'] ?? null) === 'doctor') {

            $this->Doctorservice->store([
                'user_id' => $user->id,
                'specialization' => $data['specialization'] ,
            ]);
        }

        return $this->created(new UserResource($user));
    }


    public function update(UpdateUserRequest $request, int $id)
    {
        $user = $this->userservice->find($id);

        if (! $user) {
            return $this->notFound('User not found');
        }

        $data = $request->validated();

        $updated = $this->userservice->update($user, $data);


        if (isset($data['role'])) {
            $updated->syncRoles([$data['role']]);
        }


        if (($data['role'] ?? null) === 'doctor') {

            $doctorData = [
                'user_id' => $user->id,
                        'specialization' =>$request->specialization,
            ];


            if ($user->doctor) {
                $user->doctor->update($doctorData);
            } else {
                $this->Doctorservice->store($doctorData);
            }
        } else {


            if ($user->doctor) {
                $user->doctor->delete();
            }
        }

        return $this->success(new UserResource($updated));
    }

    public function destroy(int $id): JsonResponse
    {
        $User = $this->userservice->find($id);

        if (! $User) {
            return $this->notFound('User not found');
        }

        $this->userservice->delete($User);

        return $this->success(null, 'تم الحذف بنجاح');
    }
}
