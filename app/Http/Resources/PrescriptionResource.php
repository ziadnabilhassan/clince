<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrescriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'visit_id' => $this->visit_id,
            'notes' => $this->notes,

            'visit' => new VisitResource($this->whenLoaded('visit')),
            'items' => PrescriptionItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
