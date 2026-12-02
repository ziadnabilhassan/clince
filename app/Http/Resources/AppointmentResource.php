<?php

namespace App\Http\Resources;

use App\Http\Resources\VisitResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'branch_id' => $this->branch_id,
            'appointment_date' => $this->appointment_date?->format('Y-m-d H:i:s'),
            'status' => $this->status,
            'status_label' => $this->status?->label() ?? $this->status,
            'type' => $this->type,
            'has_visit' => $this->visit()->exists(),

            'patient' => new PatientResource($this->whenLoaded('patient')),
            'branch' => new BranchResource($this->whenLoaded('branch')),
            'doctor' => [
                'id' => $this->doctor?->id,
                'specialization' => $this->doctor?->specialization,
                'user_id' => $this->doctor?->user_id,
                'name' => $this->doctor?->user?->name,
                'email' => $this->doctor?->user?->email,
            ],
            'visit' => $this->visit()->exists(),
        ];
    }
}
