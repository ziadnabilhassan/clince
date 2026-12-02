<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'second_phone' => $this->second_phone,
            'is_active' => $this->is_active,
            'branch_times' => BranchTimeResource::collection($this->whenLoaded('branchTimes')),
        ];
    }
}
