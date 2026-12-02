<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicalFileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'medical_history_id' => $this->medical_history_id,
            'file_name'          => $this->file_name,
            'file_path'          => $this->file_path,

    'file_url' => url('/medical-file/' . $this->id),
            'file_type'          => $this->file_type,
            'notes'              => $this->notes,
            'date'               => $this->date,
        ];
    }
}
