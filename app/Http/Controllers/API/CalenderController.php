<?php


namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Visit;
use App\Http\Resources\AppointmentResource;
use App\Services\AppointmentService;
use App\Http\Resources\VisitResource;
use App\Services\VisitService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

use Illuminate\Http\Request;

class CalenderController extends Controller
{
    use ApiResponse;

    protected AppointmentService $appointmentService;
    protected VisitService $visitService;

    public function __construct(AppointmentService $appointmentService, VisitService $visitService)
    {
        $this->appointmentService = $appointmentService;
        $this->visitService = $visitService;
    }

    public function appointment(): JsonResponse
    {

                $appointments = Appointment::with([
                'patient:id,full_name,phone',
                'branch:id,name',
                'doctor.user:id,name'
            ])->get();
        return $this->success(AppointmentResource::collection($appointments));
    }
    public function visit(): JsonResponse
    {

            $visits = Visit::with([
    'patient:id,full_name,phone',
    'branch:id,name',
    'doctor.user:id,name',
])->get();
        return $this->success(VisitResource::collection($visits));
    }
}
