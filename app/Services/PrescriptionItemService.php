<?php

namespace App\Services;

use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Database\Eloquent\Collection;

class PrescriptionItemService
{
    public function storeMany(int $prescriptionId, array $items): Collection
    {
        $prescription = Prescription::findOrFail($prescriptionId);

        return $prescription->items()->createMany($items);
    }

    public function update(int $itemId, array $data): PrescriptionItem
    {
        $item = PrescriptionItem::findOrFail($itemId);
        $item->update($data);

        return $item;
    }

    public function deleteFromPrescription(int $prescriptionId, int $itemId): bool
    {
        $item = PrescriptionItem::where('prescription_id', $prescriptionId)->where('id', $itemId)->first();

        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
