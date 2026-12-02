<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchTimeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'branch_id' => $this->branch_id,
            'day' => $this->day,
            'day_view' => $this->day->label(),
            'from_time' => $this->from_time ? $this->from_time->format('H:i') : null,
            'to_time' => $this->to_time ? $this->to_time->format('H:i') : null,
            'status' => $this->status,
        ];
    }
}
