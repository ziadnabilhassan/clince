<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'full_name' => $this->full_name,
            'gender' => $this->gender,
            'birth_date' => $this->birth_date,
            'phone' => $this->phone,
            'email' => $this->email,
            'age' => $this->birth_date ? Carbon::parse($this->birth_date)->age : null,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),

            // 'appointments' => AppointmentResource::collection($this->whenLoaded('appointments')),
            // 'visits' => VisitResource::collection($this->whenLoaded('visits')),
            // 'medical_histories' => MedicalHistoryResource::collection($this->whenLoaded('medicalHistories')),
        ];
    }
}
