<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicalHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {



        return [
            'id' => $this->id,

            'patient_id' => $this->patient_id,

            'diagnosis_name' => $this->diagnosis_name,

            'description' => $this->description,

            'diagnosis_date' => $this->diagnosis_date,

            'medical_files' => MedicalFileResource::collection(
                $this->whenLoaded('medicalFiles')
            ),

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}
