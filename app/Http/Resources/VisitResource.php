<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'branch_id' => $this->branch_id,
            'appointment_id' => $this->appointment_id,
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'visit_date' => $this->visit_date?->format('Y-m-d H:i:s'),
            'diagnosis' => $this->diagnosis,
            'type' => (bool) $this->type,
            'type_label' => $this->type == 1 ? 'استشارة' : 'كشف جديد',
            'price' => $this->price,
            'diagnosis' => $this->diagnosis,
            'status' => $this->status,
            'has_prescription' => $this->prescription()->exists(),

            'doctor' => $this->whenLoaded('doctor', function () {
                return [
                    'id' => $this->doctor->id,
                    'specialization' => $this->doctor->specialization,
                    'user_id' => $this->doctor->user_id,
                    'name' => $this->doctor?->user?->name,
                    'email' => $this->doctor?->user?->email,
                ];
            }),
            'branch' => new BranchResource($this->whenLoaded('branch')),
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'appointment' => new AppointmentResource($this->whenLoaded('appointment')),
            'prescription' => new PrescriptionResource($this->whenLoaded('prescription')),
        ];
    }
}
